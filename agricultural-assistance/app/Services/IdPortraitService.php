<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;

class IdPortraitService
{
    /**
     * Crop a portrait region from the original ID image.
     *
     * Coordinates are normalized from 0 to 1 relative
     * to the original image dimensions.
     */
    public function crop(
        string $sourcePath,
        float $x,
        float $y,
        float $width,
        float $height
    ): UploadedFile {
        if (!extension_loaded('gd')) {
            throw new RuntimeException('PHP GD is unavailable.');
        }

        foreach ([$x, $y, $width, $height] as $coordinate) {
            if (!is_finite($coordinate)) {
                throw new RuntimeException('Invalid crop coordinates.');
            }
        }

        if (
            $x < 0 || $y < 0 ||
            $width <= 0 || $height <= 0 ||
            $x + $width > 1 ||
            $y + $height > 1
        ) {
            throw new RuntimeException('The portrait selection is outside the image.');
        }

        $imageInfo = getimagesize($sourcePath);

        if (!$imageInfo) {
            throw new RuntimeException('The ID image cannot be opened.');
        }

        [$imageWidth, $imageHeight, $imageType] = $imageInfo;

        if ($imageWidth < 160 || $imageHeight < 160) {
            throw new RuntimeException('The ID image resolution is too small.');
        }

        if ($imageType === IMAGETYPE_JPEG) {
            $source = imagecreatefromjpeg($sourcePath);
        } elseif ($imageType === IMAGETYPE_PNG) {
            $source = imagecreatefrompng($sourcePath);
        } else {
            throw new RuntimeException('Only JPEG and PNG images are supported.');
        }

        if (!$source) {
            throw new RuntimeException('Unable to process the ID image.');
        }

        $cropX = (int) round($x * $imageWidth);
        $cropY = (int) round($y * $imageHeight);
        $cropWidth = (int) round($width * $imageWidth);
        $cropHeight = (int) round($height * $imageHeight);

        $cropWidth = min($cropWidth, $imageWidth - $cropX);
        $cropHeight = min($cropHeight, $imageHeight - $cropY);

        if (
            $cropWidth < 80 ||
            $cropHeight < 80 ||
            $cropWidth * $cropHeight > 8000000
        ) {
            imagedestroy($source);

            throw new RuntimeException('The selected portrait area is invalid.');
        }

        $cropped = imagecreatetruecolor($cropWidth, $cropHeight);

        imagecopy(
            $cropped,
            $source,
            0,
            0,
            $cropX,
            $cropY,
            $cropWidth,
            $cropHeight
        );

        imagedestroy($source);

        $temporaryPath = tempnam(sys_get_temp_dir(), 'id_portrait_');

        if ($temporaryPath === false) {
            imagedestroy($cropped);

            throw new RuntimeException('Unable to create a temporary portrait file.');
        }

        imagejpeg($cropped, $temporaryPath, 95);
        imagedestroy($cropped);

        return new UploadedFile(
            $temporaryPath,
            'id_portrait.jpg',
            'image/jpeg',
            null,
            true
        );
    }
}
