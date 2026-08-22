<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /**
     * Upload an image file, convert it to WebP format, and save to public storage.
     *
     * @param UploadedFile $file
     * @param string $folder (e.g. 'umkm', 'unit-desa', 'agenda', 'products')
     * @param int $quality (1-100)
     * @return string Relative storage path (e.g. 'umkm/abcdef123456.webp')
     */
    public static function uploadAndConvertToWebp(UploadedFile $file, string $folder, int $quality = 82): string
    {
        $filename = Str::random(40) . '.webp';
        $folderClean = trim($folder, '/');
        $relativeWebpPath = $folderClean . '/' . $filename;

        $tempSourcePath = $file->getRealPath();
        $targetDiskPath = storage_path('app/public/' . $relativeWebpPath);

        $targetDir = dirname($targetDiskPath);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        // 1. Try GD image functions if GD extension is loaded
        if (extension_loaded('gd') && function_exists('imagewebp')) {
            $image = null;
            $mime = $file->getMimeType();

            if (in_array($mime, ['image/jpeg', 'image/jpg'])) {
                $image = @imagecreatefromjpeg($tempSourcePath);
            } elseif ($mime === 'image/png') {
                $image = @imagecreatefrompng($tempSourcePath);
                if ($image) {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }
            } elseif ($mime === 'image/webp') {
                $image = @imagecreatefromwebp($tempSourcePath);
            } elseif ($mime === 'image/gif') {
                $image = @imagecreatefromgif($tempSourcePath);
            }

            if ($image) {
                imagewebp($image, $targetDiskPath, $quality);
                imagedestroy($image);
                return $relativeWebpPath;
            }
        }

        // 2. Try ImageMagick CLI ('magick' or 'convert')
        $magickCmd = null;
        if (shell_exec('which magick 2>&1')) {
            $magickCmd = 'magick';
        } elseif (shell_exec('which convert 2>&1')) {
            $magickCmd = 'convert';
        }

        if ($magickCmd) {
            $cmd = sprintf(
                '%s %s -quality %d %s 2>&1',
                $magickCmd,
                escapeshellarg($tempSourcePath),
                $quality,
                escapeshellarg($targetDiskPath)
            );
            exec($cmd, $output, $returnVar);

            if ($returnVar === 0 && file_exists($targetDiskPath) && filesize($targetDiskPath) > 0) {
                return $relativeWebpPath;
            }
        }

        // 3. Fallback to standard storage if conversion fails
        return $file->store($folderClean, 'public');
    }
}
