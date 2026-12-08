<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;

if (!function_exists('orcaImage')) {

    /**
     * Generate and cache card image.
     *
     * @param string $relativePath Path relative to public/
     * @param string $size
     * @return string
     */
    function orcaImage($relativePath, $size = 'card')
    {
        // Hero and original images are never resized
        if ($size !== 'card') {
            return asset(ltrim(
                str_replace('\\', '/', $relativePath),
                '/'
            ));
        }

        $relativePath = str_replace('\\', '/', $relativePath);
        $relativePath = ltrim($relativePath, '/');

        $sourcePath = public_path($relativePath);

        // Original missing
        if (!is_file($sourcePath)) {
            return asset($relativePath);
        }

        // Validate image
        $info = @getimagesize($sourcePath);

        if (!$info) {
            return asset($relativePath);
        }

        $mime = $info['mime'] ?? '';

        if (!in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {
            return asset($relativePath);
        }

        // Image settings
        $width = 450;
        $quality = 82;

        // WebP support
        $gdInfo = function_exists('gd_info') ? gd_info() : [];

        $supportsWebp =
            !empty($gdInfo['WebP Support']) &&
            function_exists('imagewebp');

        $format = $supportsWebp ? 'webp' : 'jpg';

        // Cache key
        $cacheKey = md5(
            $relativePath . '|' .
            filesize($sourcePath) . '|' .
            filemtime($sourcePath) . '|' .
            $width . '|' .
            $quality . '|' .
            $format
        );

        $cacheDir = storage_path('app/public/resized/card');

        $filename = $cacheKey . '.' . $format;

        $cachePath = $cacheDir . DIRECTORY_SEPARATOR . $filename;

        $cacheUrl = asset('storage/resized/card/' . $filename);

        // Serve existing cached image
        if (is_file($cachePath) && filesize($cachePath) > 0) {
            return $cacheUrl;
        }

        try {
            File::ensureDirectoryExists($cacheDir, 0755);

            $image = Image::make($sourcePath);

            $image->orientate();

            // Resize proportionally without upscaling
            $image->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // Encode
            if ($format === 'jpg') {
                // Flatten transparency against white
                $image->resizeCanvas(
                    $image->width(),
                    $image->height(),
                    'center',
                    false,
                    '#ffffff'
                );
            }

            $image->encode($format, $quality);

            $image->save($cachePath);

            $image->destroy();

            return $cacheUrl;

        } catch (\Throwable $e) {
            Log::warning('ORCA card image processing failed', [
                'image' => $relativePath,
                'error' => $e->getMessage(),
            ]);

            return asset($relativePath);
        }
    }
}
