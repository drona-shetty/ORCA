<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;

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
        $relativePath = str_replace('\\', '/', (string) $relativePath);
        $relativePath = ltrim($relativePath, '/');

        $profiles = [
            'thumbnail' => ['width' => 180, 'quality' => 78],
            'card'      => ['width' => 450, 'quality' => 82],
        ];

        // Original and unknown profiles bypass processing.
        if (!isset($profiles[$size])) {
            return asset($relativePath);
        }

        $sourcePath = public_path($relativePath);

        if (!is_file($sourcePath) || !is_readable($sourcePath)) {
            return asset($relativePath);
        }

        $info = @getimagesize($sourcePath);

        if (!$info || !in_array($info['mime'] ?? '', [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {
            return asset($relativePath);
        }

        $width = $profiles[$size]['width'];
        $quality = $profiles[$size]['quality'];

        $gdInfo = function_exists('gd_info') ? gd_info() : [];
        $supportsWebp = !empty($gdInfo['WebP Support']) && function_exists('imagewebp');
        $format = $supportsWebp ? 'webp' : 'jpg';

        $sourceSize = @filesize($sourcePath);
        $sourceModified = @filemtime($sourcePath);

        if ($sourceSize === false || $sourceModified === false) {
            return asset($relativePath);
        }

        // Resolve aliases and symlinks to one physical source identity. This lets
        // the same file share a cached variant even when referenced through
        // different relative paths in different parts of the site.
        $canonicalSourcePath = realpath($sourcePath);
        $sourceIdentity = $canonicalSourcePath !== false
            ? str_replace('\\\\', '/', $canonicalSourcePath)
            : $relativePath;

        // The key changes when the source or processing profile changes.
        // The canonical path makes aliases of the same physical file converge
        // on one cache file and one generation lock.
        $cacheKey = md5(implode('|', [
            $sourceIdentity,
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

        // Fast path: reuse an already-generated, valid variant.
        if (is_file($cachePath) && @filesize($cachePath) > 0 && @getimagesize($cachePath)) {
            return $cacheUrl;
        }

        $image = null;
        $temporaryPath = null;
        $lockHandle = null;

        try {
            File::ensureDirectoryExists($cacheDir, 0755);

            // Serialize generation for this exact source/profile cache key.
            $lockHandle = @fopen($cachePath . '.lock', 'c');

            if (!$lockHandle || !flock($lockHandle, LOCK_EX)) {
                return asset($relativePath);
            }

            // Another request may have completed while this request waited.
            if (is_file($cachePath) && @filesize($cachePath) > 0 && @getimagesize($cachePath)) {
                return $cacheUrl;
            }

            $image = Image::make($sourcePath);
            $image->orientate();

            $image->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            // JPEG does not support transparency.
            if ($format === 'jpg') {
                $image->resizeCanvas(
                    $image->width(),
                    $image->height(),
                    'center',
                    false,
                    '#ffffff'
                );
            }

            // Save using the explicit format because the temporary filename ends in .tmp.
            // Write to a temporary file, validate it, then publish atomically.
            $temporaryPath = $cachePath . '.' . getmypid() . '.' . uniqid('', true) . '.tmp';
            $image->save($temporaryPath, $quality, $format);

            if (!is_file($temporaryPath) || @filesize($temporaryPath) <= 0 || !@getimagesize($temporaryPath)) {
                throw new \RuntimeException('Generated image cache is missing or invalid.');
            }

            if (!@rename($temporaryPath, $cachePath)) {
                throw new \RuntimeException('Unable to move generated image into cache.');
            }

            return $cacheUrl;

        } catch (\Throwable $e) {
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
                } catch (\Throwable $ignored) {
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
