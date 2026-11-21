<?php

namespace Tests\Unit;

use App\Services\LogoBackgroundRemover;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LogoBackgroundRemoverTest extends TestCase
{
    #[Test]
    public function it_clears_solid_corner_backgrounds_from_png_logos(): void
    {
        $remover = new LogoBackgroundRemover;
        $source = $this->makeSolidBackgroundPng(whiteBackground: true);

        $processed = $remover->toTransparentPngBinary($source);
        $pixels = $this->decodeRgbaPixels($processed);

        $this->assertSame(0, $pixels[0][3], 'Top-left corner should be transparent.');
        $this->assertSame(0, $pixels[2][3], 'Top-right corner should be transparent.');
        $this->assertSame(0, $pixels[6][3], 'Bottom-left corner should be transparent.');
        $this->assertSame(0, $pixels[8][3], 'Bottom-right corner should be transparent.');
        $this->assertSame(255, $pixels[4][3], 'Center logo pixel should stay opaque.');
        $this->assertSame([220, 40, 40], [$pixels[4][0], $pixels[4][1], $pixels[4][2]]);
    }

    #[Test]
    public function it_clears_black_corner_backgrounds_from_png_logos(): void
    {
        $remover = new LogoBackgroundRemover;
        $source = $this->makeSolidBackgroundPng(whiteBackground: false);

        $processed = $remover->toTransparentPngBinary($source);
        $pixels = $this->decodeRgbaPixels($processed);

        $this->assertSame(0, $pixels[0][3]);
        $this->assertSame(255, $pixels[4][3]);
        $this->assertSame([200, 200, 210], [$pixels[4][0], $pixels[4][1], $pixels[4][2]]);
    }

    private function makeSolidBackgroundPng(bool $whiteBackground): string
    {
        $bg = $whiteBackground ? [255, 255, 255, 255] : [0, 0, 0, 255];
        $fg = $whiteBackground ? [220, 40, 40, 255] : [200, 200, 210, 255];
        $pixels = [];

        for ($i = 0; $i < 9; $i++) {
            $pixels[] = $i === 4 ? $fg : $bg;
        }

        return $this->encodeRgbaPng(3, 3, $pixels);
    }

    /**
     * @param  list<array{0:int,1:int,2:int,3:int}>  $pixels
     */
    private function encodeRgbaPng(int $width, int $height, array $pixels): string
    {
        $raw = '';
        $index = 0;

        for ($y = 0; $y < $height; $y++) {
            $raw .= "\0";

            for ($x = 0; $x < $width; $x++) {
                [$r, $g, $b, $a] = $pixels[$index++];
                $raw .= chr($r).chr($g).chr($b).chr($a);
            }
        }

        $ihdr = pack('NNCCCCC', $width, $height, 8, 6, 0, 0, 0);
        $idat = zlib_encode($raw, ZLIB_ENCODING_DEFLATE, 6);

        return "\x89PNG\r\n\x1a\n"
            .$this->pngChunk('IHDR', $ihdr)
            .$this->pngChunk('IDAT', $idat)
            .$this->pngChunk('IEND', '');
    }

    /**
     * @return list<array{0:int,1:int,2:int,3:int}>
     */
    private function decodeRgbaPixels(string $binary): array
    {
        $offset = 8;
        $width = 0;
        $height = 0;
        $compressed = '';

        while ($offset + 8 <= strlen($binary)) {
            $length = unpack('N', substr($binary, $offset, 4))[1];
            $type = substr($binary, $offset + 4, 4);
            $data = substr($binary, $offset + 8, $length);
            $offset += 12 + $length;

            if ($type === 'IHDR') {
                $header = unpack('Nwidth/Nheight', $data);
                $width = (int) $header['width'];
                $height = (int) $header['height'];
            }

            if ($type === 'IDAT') {
                $compressed .= $data;
            }

            if ($type === 'IEND') {
                break;
            }
        }

        $raw = zlib_decode($compressed);
        $this->assertNotFalse($raw);

        $pixels = [];
        $position = 0;

        for ($y = 0; $y < $height; $y++) {
            $position++;

            for ($x = 0; $x < $width; $x++) {
                $pixels[] = [
                    ord($raw[$position++]),
                    ord($raw[$position++]),
                    ord($raw[$position++]),
                    ord($raw[$position++]),
                ];
            }
        }

        return $pixels;
    }

    private function pngChunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
