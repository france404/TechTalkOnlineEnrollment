<?php

namespace App\Services;

use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CertificateGenerator
{
    public const TEMPLATE_PATH = 'certificate-templates/default.jpg';

    public const FONT_PATH = 'fonts/LiberationSans-Bold.ttf';

    /**
     * Preferred template location (version-controlled). Falls back to storage/app.
     */
    public const TEMPLATE_RESOURCE_PATH = 'certificate-templates/default.jpg';

    /**
     * Vertical center of the recipient name on the 1024x723 template.
     * Measured from the baked-in sample name glyphs (approx. Y=358).
     */
    private const NAME_CENTER_Y_RATIO = 0.495;

    /**
     * Height of the band wiped before drawing a new name (relative to image height).
     * Must fully cover the sample name glyphs (~33px) plus padding.
     */
    private const NAME_BAND_HEIGHT_RATIO = 0.08;

    /**
     * Horizontal padding inside which the name must fit (relative to image width).
     */
    private const NAME_HORIZONTAL_PADDING_RATIO = 0.12;

    /**
     * Starting font size as a fraction of image height; shrinks to fit long names.
     */
    private const BASE_FONT_SIZE_RATIO = 0.055;

    private const MIN_FONT_SIZE = 18;

    private const TEXT_COLOR = [17, 17, 17];

    /**
     * Generate (or regenerate) the PNG certificate image for a certificate row.
     */
    public function generate(Certificate $certificate): string
    {
        $certificate->loadMissing('certificateBatch');

        $templatePath = $this->resolveTemplatePath();
        $fontPath = $this->resolveFontPath();
        $name = mb_strtoupper(trim($certificate->recipient_name));

        if ($name === '') {
            throw new RuntimeException('Certificate recipient name cannot be empty.');
        }

        $image = @imagecreatefromjpeg($templatePath);

        if ($image === false) {
            throw new RuntimeException('Unable to load the certificate template image.');
        }

        $width = imagesx($image);
        $height = imagesy($image);

        $this->clearNameBand($image, $width, $height);
        $this->drawCenteredName($image, $fontPath, $name, $width, $height);

        ob_start();
        imagepng($image, null, 6);
        $binary = (string) ob_get_clean();
        unset($image);

        if ($binary === '') {
            throw new RuntimeException('Failed to encode the certificate PNG.');
        }

        $relativePath = sprintf(
            'certificates/%d/%d.png',
            $certificate->certificate_batch_id,
            $certificate->id
        );

        Storage::disk('local')->put($relativePath, $binary);

        $certificate->forceFill([
            'file_path' => $relativePath,
            'status' => $certificate->status === Certificate::STATUS_RELEASED
                ? Certificate::STATUS_RELEASED
                : Certificate::STATUS_GENERATED,
        ])->save();

        return $relativePath;
    }

    public function resolveTemplatePath(): string
    {
        $resourcePath = resource_path(self::TEMPLATE_RESOURCE_PATH);

        if (is_file($resourcePath)) {
            return $resourcePath;
        }

        $storagePath = storage_path('app/'.self::TEMPLATE_PATH);

        if (is_file($storagePath)) {
            return $storagePath;
        }

        throw new RuntimeException('Certificate template is missing at '.$resourcePath);
    }

    public function resolveFontPath(): string
    {
        $path = resource_path(self::FONT_PATH);

        if (! is_file($path)) {
            throw new RuntimeException('Certificate font is missing at '.$path);
        }

        return $path;
    }

    /**
     * Remove any baked-in sample name from the template before drawing.
     *
     * Clones the full-width row just above the name band so the watermark
     * texture stays natural instead of painting a flat rectangle.
     *
     * @param  \GdImage  $image
     */
    private function clearNameBand($image, int $width, int $height): void
    {
        $bandHeight = (int) round($height * self::NAME_BAND_HEIGHT_RATIO);
        $centerY = (int) round($height * self::NAME_CENTER_Y_RATIO);
        $top = max(0, $centerY - (int) round($bandHeight / 2));
        $bottom = min($height - 1, $top + $bandHeight);
        $sourceY = max(0, $top - 2);

        $source = imagecreatetruecolor($width, 1);
        imagecopy($source, $image, 0, 0, 0, $sourceY, $width, 1);

        for ($y = $top; $y <= $bottom; $y++) {
            imagecopy($image, $source, 0, $y, 0, 0, $width, 1);
        }

        unset($source);
    }

    /**
     * @param  \GdImage  $image
     */
    private function drawCenteredName($image, string $fontPath, string $name, int $width, int $height): void
    {
        $maxTextWidth = (int) round($width * (1 - (2 * self::NAME_HORIZONTAL_PADDING_RATIO)));
        $fontSize = (int) round($height * self::BASE_FONT_SIZE_RATIO);
        $color = imagecolorallocate($image, ...self::TEXT_COLOR);

        while ($fontSize > self::MIN_FONT_SIZE) {
            $box = imagettfbbox($fontSize, 0, $fontPath, $name);

            if ($box === false) {
                throw new RuntimeException('Unable to measure certificate name text.');
            }

            $textWidth = abs($box[2] - $box[0]);

            if ($textWidth <= $maxTextWidth) {
                break;
            }

            $fontSize--;
        }

        $box = imagettfbbox($fontSize, 0, $fontPath, $name);

        if ($box === false) {
            throw new RuntimeException('Unable to measure certificate name text.');
        }

        $textWidth = abs($box[2] - $box[0]);
        $textHeight = abs($box[7] - $box[1]);
        $x = (int) round(($width - $textWidth) / 2);
        $y = (int) round(($height * self::NAME_CENTER_Y_RATIO) + ($textHeight / 2));

        $drawn = imagettftext($image, $fontSize, 0, $x, $y, $color, $fontPath, $name);

        if ($drawn === false) {
            throw new RuntimeException('Unable to draw the certificate recipient name.');
        }
    }
}
