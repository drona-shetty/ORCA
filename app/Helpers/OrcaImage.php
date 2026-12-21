<?php

use Illuminate\\Support\\Facades\\File;
use Illuminate\\Support\\Facades\\Log;
use Intervention\\Image\\Facades\\Image;

if (!function_exists('orcaImage')) {

    /**
     * Return an original image or generate and cache a resized image variant.
     *
     * Supported profiles:
     * - thumbnail: 180px wide, for avatars and compact previews.
     * - card:      450px wide, for article cards and media grids.
     * - original:  bypass processing and return the source image.
     *
     * @param string $relativePath Path relative to public/
     * @param string $size
     * @return string
     */
    function orcaImage($relativePath, $size = 'card')
    {
        $relativePath = str_replace('\\\\', '/', (string) $relativePath);
        $relativePath = ltrim($relativePath, '/');

        // Unknown profiles and original images always bypass conversion.
        $profiles = [
            'thumbnail' => ['width' => 180, 'quality' => 78],
            'card'      => ['width' => 450, 'quality' => 82],
        ];

        if (!isset($profiles[$size])) {
            return asset($relativePath);
        }

        $sourcePath = public_path($relativePath);

        if (!is_file($sourcePath) || !is_readable($sourcePath)) {
            return asset($relativePath);
        }

        // Validate source format before asking Intervention Image to decode it.
        $info = @getimagesize($sourcePath);

        if (!$info || !in_array($info['mime'] ?? '', [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {
            return asset($relativePath);
        }

        $settings = $profiles[$size];
        $width = $settings['width'];
        $quality = $settings['quality'];

        $gdInfo = function_exists('gd_info') ? gd_info() : [];
        $supportsWebp = !empty($gdInfo['WebP Support']) && function_exists('imagewebp');
        $format = $supportsWebp ? 'webp' : 'jpg';

        // Source metadata + profile settings make each variant deterministic.
        // A changed original or changed profile automatically gets a new cache key.
        $sourceSize = @filesize($sourcePath);
        $sourceModified = @filemtime($sourcePath);

        if ($sourceSize === false || $sourceModified === false) {
            return asset($relativePath);
        }

        $cacheKey = md5(implode('|', [
            $relativePath,
            $sourceSize,
            $sourceModified,
            $width,
            $quality,
            $format,
        ]));

        $cacheDir = storage_path('app/public/resized/' . $size);
        $filename = $cacheKey . '.' . $format;
        $cachePath = $cacheDir . DIRECTORY_SEPARATOR . $filename;
        $cacheUrl = asset('storage/resized/' . $size . '/' . $filename);

        // Fast path: do not decode or resize an image if a valid cached file exists.
        if (is_file($cachePath) && @filesize($cachePath) > 0 && @getimagesize($cachePath)) {
            return $cacheUrl;
        }

        $image = null;
        $temporaryPath = null;
        $lockHandle = null;

        try {
            File::ensureDirectoryExists($cacheDir, 0755);

            // One worker converts a given variant at a time. Other requests wait,
            // then reuse the completed cache file instead of repeating the work.
            $lockHandle = @fopen($cachePath . '.lock', 'c');

            if (!$lockHandle || !flock($lockHandle, LOCK_EX)) {
                return asset($relativePath);
            }

            // Recheck after acquiring the lock: another request may have finished.
            if (is_file($cachePath) && @filesize($cachePath) > 0 && @getimagesize($cachePath)) {
                return $cacheUrl;
            }

            $image = Image::make($sourcePath);
            $image->orientate();

            // Resize proportionally and never upscale small source images.
            $image->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // JPEG cannot preserve transparency; flatten it against white.
            if ($format === 'jpg') {
                $image->resizeCanvas(
                    $image->width(),
                    $image->height(),
                    'center',
                    false,
                    '#ffffff'
                );
            }

            $image->encode($format, $quality);

            // Write to a temporary file and atomically rename to avoid partial caches.
            $temporaryPath = $cachePath . '.' . getmypid() . '.' . uniqid('', true) . '.tmp';
            $image->save($temporaryPath);

            if (!is_file($temporaryPath) || @filesize($temporaryPath) <= 0 || !@getimagesize($temporaryPath)) {
                throw new \\RuntimeException('Generated image cache is missing or invalid.');
            }

            if (!@rename($temporaryPath, $cachePath)) {
                throw new \\RuntimeException('Unable to move generated image into cache.');
            }

            return $cacheUrl;

        } catch (\\Throwable $e) {
            Log::warning('ORCA image processing failed', [
                'image' => $relativePath,
                'profile' => $size,
                'error' => $e->getMessage(),
            ]);

            return asset($relativePath);

        } finally {
            if ($image) {
                try {
                    $image->destroy();
                } catch (\\Throwable $ignored) {
                    // Ignore cleanup errors.
                }
            }

            if ($temporaryPath && is_file($temporaryPath)) {
                @unlink($temporaryPath);
            }

            if ($lockHandle) {
                flock($lockHandle, LOCK_UN);
                fclose($lockHandle);
            }
        }
    }
}
