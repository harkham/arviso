<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Encoders\JpegEncoder;

class ImageService
{
    protected function storageDisk(): string
    {
        return config('filesystems.default');
    }
    /**
     * Compress and store an uploaded image.
     *
     * @param UploadedFile $file The uploaded file
     * @param string $directory Storage directory (e.g., 'models/123/images')
     * @param string $type Image type for config (model_image, thumbnail, logo, banner)
     * @return string The stored file path
     */
    public function compressAndStore(UploadedFile $file, string $directory, string $type = 'model_image'): string
    {
        // Get settings for this image type
        $settings = config("images.types.{$type}", [
            'max_width' => 2000,
            'max_height' => 2000,
            'quality' => config('images.quality', 80),
        ]);

        $quality = $settings['quality'] ?? config('images.quality', 80);
        $maxWidth = $settings['max_width'] ?? 2000;
        $maxHeight = $settings['max_height'] ?? 2000;
        $convertToWebp = config('images.convert_to_webp', true);

        // Load image with Intervention
        $image = Image::read($file->getRealPath());

        // Scale down if larger than max dimensions (maintain aspect ratio)
        $image->scaleDown($maxWidth, $maxHeight);

        // Determine output format and filename
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $sanitizedName = preg_replace('/[^a-zA-Z0-9_-]/', '', $originalName);
        $uniqueName = $sanitizedName . '_' . uniqid();

        if ($convertToWebp) {
            $extension = 'webp';
            $encoded = $image->encode(new WebpEncoder($quality));
        } else {
            $extension = 'jpg';
            $encoded = $image->encode(new JpegEncoder($quality));
        }

        $filename = "{$uniqueName}.{$extension}";
        $path = "{$directory}/{$filename}";

        // Store the compressed image
        Storage::disk($this->storageDisk())->put($path, $encoded->toString());

        return $path;
    }

    /**
     * Compress an existing image in storage (for batch processing).
     *
     * @param string $path Path to existing file in storage
     * @param string $type Image type for config
     * @return string|null New path if compressed, null if failed
     */
    public function compressExisting(string $path, string $type = 'model_image'): ?string
    {
        $disk = $this->storageDisk();

        if (!Storage::disk($disk)->exists($path)) {
            return null;
        }

        $settings = config("images.types.{$type}", [
            'max_width' => 2000,
            'max_height' => 2000,
            'quality' => config('images.quality', 80),
        ]);

        $quality = $settings['quality'] ?? config('images.quality', 80);
        $maxWidth = $settings['max_width'] ?? 2000;
        $maxHeight = $settings['max_height'] ?? 2000;
        $convertToWebp = config('images.convert_to_webp', true);

        try {
            // For cloud storage, we need to download the file first
            $fileContent = Storage::disk($disk)->get($path);
            $image = Image::read($fileContent);

            // Scale down if needed
            $image->scaleDown($maxWidth, $maxHeight);

            // Prepare new filename
            $directory = dirname($path);
            $originalName = pathinfo($path, PATHINFO_FILENAME);

            if ($convertToWebp) {
                $extension = 'webp';
                $encoded = $image->encode(new WebpEncoder($quality));
            } else {
                $extension = 'jpg';
                $encoded = $image->encode(new JpegEncoder($quality));
            }

            $newFilename = "{$originalName}.{$extension}";
            $newPath = "{$directory}/{$newFilename}";

            // Store compressed version
            Storage::disk($disk)->put($newPath, $encoded->toString());

            // Delete original if different path
            if ($newPath !== $path) {
                Storage::disk($disk)->delete($path);
            }

            return $newPath;

        } catch (\Exception $e) {
            \Log::error("Failed to compress image {$path}: " . $e->getMessage());
            return null;
        }
    }
}
