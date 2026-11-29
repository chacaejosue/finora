<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServicioImagenProducto
{
    /**
     * Almacena la imagen optimizada en WebP en dos resoluciones:
     * - Detalle (máx. 1200px) en `productos/{nombre}.webp`
     * - Miniatura para tarjetas (máx. 480px) en `productos/thumbs/{nombre}.webp`
     */
    public function storeOptimized(UploadedFile $file): string
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return $file->store('productos', 'public');
        }

        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false) {
            return $file->store('productos', 'public');
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return $file->store('productos', 'public');
        }

        $source = $this->applyExifOrientation($source, $file);
        imagepalettetotruecolor($source);
        imagealphablending($source, true);
        imagesavealpha($source, true);

        $baseName = Str::uuid()->toString().'.webp';
        $detailPath = 'productos/'.$baseName;
        $thumbPath = 'productos/thumbs/'.$baseName;

        $detailBinary = $this->resizeToWebp($source, 1200, 85);
        $thumbBinary = $this->resizeToWebp($source, 480, 80);

        if ($detailBinary === null || $thumbBinary === null) {
            return $file->store('productos', 'public');
        }

        Storage::disk('public')->put($detailPath, $detailBinary);
        Storage::disk('public')->put($thumbPath, $thumbBinary);

        return $detailPath;
    }

    private function resizeToWebp(\GdImage $source, int $maxDimension, int $quality): ?string
    {
        $width = imagesx($source);
        $height = imagesy($source);
        if ($width <= 0 || $height <= 0) {
            return null;
        }

        $scale = min(1.0, $maxDimension / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        $ok = imagewebp($canvas, null, $quality);
        $binary = ob_get_clean();

        return ($ok && is_string($binary)) ? $binary : null;
    }

    private function applyExifOrientation(\GdImage $image, UploadedFile $file): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $mime = $file->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/jpg'], true)) {
            return $image;
        }

        $exif = @exif_read_data($file->getRealPath());
        $orientation = $exif['Orientation'] ?? null;

        return match ($orientation) {
            3 => imagerotate($image, 180, 0) ?: $image,
            6 => imagerotate($image, -90, 0) ?: $image,
            8 => imagerotate($image, 90, 0) ?: $image,
            default => $image,
        };
    }
}
