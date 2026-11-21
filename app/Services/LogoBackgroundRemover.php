<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class LogoBackgroundRemover
{
    private const TOLERANCE = 36;

    private const MAX_EDGE = 1600;

    /**
     * Store an uploaded logo as a transparent PNG with solid corner backgrounds removed.
     */
    public function storeTransparentPng(UploadedFile $file, string $directory = 'sponsors'): string
    {
        $binary = $this->toTransparentPngBinary((string) file_get_contents($file->getRealPath()));
        $path = trim($directory, '/').'/'.Str::random(40).'.png';

        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    /**
     * Rewrite an existing public-disk logo in place as a transparent PNG.
     */
    public function reprocessStoredLogo(string $path): string
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            throw new RuntimeException("Logo not found: {$path}");
        }

        $binary = $this->toTransparentPngBinary((string) $disk->get($path));
        $newPath = dirname($path).'/'.pathinfo($path, PATHINFO_FILENAME).'.png';

        $disk->put($newPath, $binary);

        if ($newPath !== $path) {
            $disk->delete($path);
        }

        return $newPath;
    }

    /**
     * Convert image binary into a transparent PNG with the solid background removed.
     */
    public function toTransparentPngBinary(string $binary): string
    {
        if (extension_loaded('gd') && function_exists('imagecreatefromstring')) {
            return $this->processWithGd($binary);
        }

        return $this->processPngWithoutGd($binary);
    }

    private function processWithGd(string $binary): string
    {
        $source = @imagecreatefromstring($binary);

        if ($source === false) {
            throw new RuntimeException('Unable to read the logo image.');
        }

        [$source, $width, $height] = $this->scaleGdImage($source);

        $canvas = imagecreatetruecolor($width, $height);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);

        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $width, $height, $transparent);
        imagealphablending($canvas, true);
        imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);

        $rgba = '';

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $color = imagecolorat($canvas, $x, $y);
                $alpha = ($color & 0x7F000000) >> 24;
                $r = ($color >> 16) & 0xFF;
                $g = ($color >> 8) & 0xFF;
                $b = $color & 0xFF;
                $rgba .= chr($r).chr($g).chr($b).chr($alpha >= 127 ? 0 : 255);
            }
        }

        $rgba = $this->clearBackground($rgba, $width, $height);
        $offset = 0;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $r = ord($rgba[$offset++]);
                $g = ord($rgba[$offset++]);
                $b = ord($rgba[$offset++]);
                $a = ord($rgba[$offset++]);
                $gdAlpha = $a >= 250 ? 0 : ($a <= 5 ? 127 : (int) round((127 * (255 - $a)) / 255));
                $color = imagecolorallocatealpha($canvas, $r, $g, $b, $gdAlpha);
                imagesetpixel($canvas, $x, $y, $color);
            }
        }

        ob_start();
        imagepng($canvas, null, 6);
        $png = (string) ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        return $png;
    }

    /**
     * @return array{0:\GdImage,1:int,2:int}
     */
    private function scaleGdImage(\GdImage $source): array
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $maxEdge = max($width, $height);

        if ($maxEdge <= self::MAX_EDGE) {
            return [$source, $width, $height];
        }

        $scale = self::MAX_EDGE / $maxEdge;
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));
        $scaled = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($scaled, false);
        imagesavealpha($scaled, true);
        imagecopyresampled($scaled, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($source);

        return [$scaled, $newWidth, $newHeight];
    }

    /**
     * Process PNG uploads when GD is unavailable.
     */
    private function processPngWithoutGd(string $binary): string
    {
        if (! str_starts_with($binary, "\x89PNG\r\n\x1a\n")) {
            throw new RuntimeException(
                'Background removal needs the GD PHP extension for JPG/WEBP logos, or upload a PNG.'
            );
        }

        [$width, $height, $rgba] = $this->decodePng($binary);
        $rgba = $this->clearBackground($rgba, $width, $height);

        return $this->encodePng($width, $height, $rgba);
    }

    private function clearBackground(string $rgba, int $width, int $height): string
    {
        if ($width < 1 || $height < 1) {
            return $rgba;
        }

        $pixelCount = $width * $height;
        $backgrounds = [];
        $samples = [0, $width - 1, ($height - 1) * $width, ($height - 1) * $width + ($width - 1)];

        foreach ($samples as $index) {
            $offset = $index * 4;
            $a = ord($rgba[$offset + 3]);

            if ($a < 16) {
                continue;
            }

            $backgrounds[] = [
                ord($rgba[$offset]),
                ord($rgba[$offset + 1]),
                ord($rgba[$offset + 2]),
            ];
        }

        if ($backgrounds === []) {
            return $rgba;
        }

        $visited = str_repeat("\0", $pixelCount);
        $queue = [];

        for ($x = 0; $x < $width; $x++) {
            $queue[] = $x;
            $queue[] = ($height - 1) * $width + $x;
        }

        for ($y = 0; $y < $height; $y++) {
            $queue[] = $y * $width;
            $queue[] = $y * $width + ($width - 1);
        }

        while ($queue !== []) {
            $index = array_pop($queue);

            if ($visited[$index] !== "\0") {
                continue;
            }

            $visited[$index] = "\1";
            $offset = $index * 4;
            $r = ord($rgba[$offset]);
            $g = ord($rgba[$offset + 1]);
            $b = ord($rgba[$offset + 2]);
            $a = ord($rgba[$offset + 3]);

            if ($a < 16 || ! $this->matchesAnyBackground($r, $g, $b, $backgrounds)) {
                continue;
            }

            $rgba[$offset] = "\0";
            $rgba[$offset + 1] = "\0";
            $rgba[$offset + 2] = "\0";
            $rgba[$offset + 3] = "\0";

            $x = $index % $width;
            $y = intdiv($index, $width);

            if ($x > 0) {
                $queue[] = $index - 1;
            }

            if ($x + 1 < $width) {
                $queue[] = $index + 1;
            }

            if ($y > 0) {
                $queue[] = $index - $width;
            }

            if ($y + 1 < $height) {
                $queue[] = $index + $width;
            }
        }

        return $rgba;
    }

    /**
     * @param  list<array{0:int,1:int,2:int}>  $backgrounds
     */
    private function matchesAnyBackground(int $r, int $g, int $b, array $backgrounds): bool
    {
        foreach ($backgrounds as [$br, $bg, $bb]) {
            if (
                abs($r - $br) <= self::TOLERANCE
                && abs($g - $bg) <= self::TOLERANCE
                && abs($b - $bb) <= self::TOLERANCE
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{0:int,1:int,2:string}
     */
    private function decodePng(string $binary): array
    {
        $offset = 8;
        $width = 0;
        $height = 0;
        $bitDepth = 8;
        $colorType = 6;
        $compressed = '';

        while ($offset + 8 <= strlen($binary)) {
            $length = unpack('N', substr($binary, $offset, 4))[1];
            $type = substr($binary, $offset + 4, 4);
            $data = substr($binary, $offset + 8, $length);
            $offset += 12 + $length;

            if ($type === 'IHDR') {
                $header = unpack('Nwidth/Nheight/CbitDepth/CcolorType', $data);
                $width = (int) $header['width'];
                $height = (int) $header['height'];
                $bitDepth = (int) $header['bitDepth'];
                $colorType = (int) $header['colorType'];
            }

            if ($type === 'IDAT') {
                $compressed .= $data;
            }

            if ($type === 'IEND') {
                break;
            }
        }

        if ($width < 1 || $height < 1 || $bitDepth !== 8 || ! in_array($colorType, [2, 6], true)) {
            throw new RuntimeException('Only 8-bit RGB/RGBA PNG logos can be processed without GD.');
        }

        if ($width * $height > self::MAX_EDGE * self::MAX_EDGE) {
            throw new RuntimeException('Logo is too large to process without the GD PHP extension.');
        }

        $raw = zlib_decode($compressed);

        if ($raw === false) {
            throw new RuntimeException('Unable to decompress the PNG logo.');
        }

        $bytesPerPixel = $colorType === 6 ? 4 : 3;
        $stride = $width * $bytesPerPixel;
        $rgba = '';
        $position = 0;
        $priorRow = str_repeat("\0", $stride);

        for ($y = 0; $y < $height; $y++) {
            $filter = ord($raw[$position++]);
            $row = substr($raw, $position, $stride);
            $position += $stride;
            $decoded = $this->paethUnfilter($filter, $row, $priorRow, $bytesPerPixel);
            $priorRow = $decoded;

            for ($x = 0; $x < $width; $x++) {
                $i = $x * $bytesPerPixel;
                $rgba .= $decoded[$i].$decoded[$i + 1].$decoded[$i + 2];
                $rgba .= $colorType === 6 ? $decoded[$i + 3] : "\xFF";
            }
        }

        return [$width, $height, $rgba];
    }

    private function paethUnfilter(int $filter, string $row, string $previous, int $bpp): string
    {
        $length = strlen($row);
        $out = '';

        for ($i = 0; $i < $length; $i++) {
            $x = ord($row[$i]);
            $a = $i >= $bpp ? ord($out[$i - $bpp]) : 0;
            $b = ord($previous[$i]);
            $c = $i >= $bpp ? ord($previous[$i - $bpp]) : 0;

            $value = match ($filter) {
                0 => $x,
                1 => ($x + $a) & 0xFF,
                2 => ($x + $b) & 0xFF,
                3 => ($x + intdiv($a + $b, 2)) & 0xFF,
                4 => ($x + $this->paethPredictor($a, $b, $c)) & 0xFF,
                default => throw new RuntimeException('Unsupported PNG filter.'),
            };

            $out .= chr($value);
        }

        return $out;
    }

    private function paethPredictor(int $a, int $b, int $c): int
    {
        $p = $a + $b - $c;
        $pa = abs($p - $a);
        $pb = abs($p - $b);
        $pc = abs($p - $c);

        if ($pa <= $pb && $pa <= $pc) {
            return $a;
        }

        if ($pb <= $pc) {
            return $b;
        }

        return $c;
    }

    private function encodePng(int $width, int $height, string $rgba): string
    {
        $raw = '';
        $offset = 0;
        $rowBytes = $width * 4;

        for ($y = 0; $y < $height; $y++) {
            $raw .= "\0".substr($rgba, $offset, $rowBytes);
            $offset += $rowBytes;
        }

        $ihdr = pack('NNCCCCC', $width, $height, 8, 6, 0, 0, 0);
        $idat = zlib_encode($raw, ZLIB_ENCODING_DEFLATE, 6);

        return "\x89PNG\r\n\x1a\n"
            .$this->pngChunk('IHDR', $ihdr)
            .$this->pngChunk('IDAT', $idat)
            .$this->pngChunk('IEND', '');
    }

    private function pngChunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
