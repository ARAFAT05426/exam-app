<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Encoders\AutoEncoder;

class ImageService
{
    protected string $disk;
    protected ImageManager $image;

    public function __construct(string $disk = 'public')
    {
        $this->disk = $disk;
        $this->image = new ImageManager(new Driver());
    }

    /**
     * Store an image with optional resizing and watermarking.
     */
    public function store(
        UploadedFile $image,
        string $folder = 'images',
        ?int $width = null,
        ?string $watermark = null
    ): string {
        $img = $this->image->read($image->getPathname());

        // Optional resize
        if ($width) {
            $img->scale(width: $width);
        }

        // Optional watermark
        if ($watermark !== false) {
            $logoPath = $watermark ?: $this->getLogo();
            if ($logoPath && file_exists($logoPath)) {
                $logo = $this->image->read($logoPath);
                $logo->scale(width: min(150, (int)($img->width() * 0.075)));
                $img->place($logo, 'top-left', 10, 10);
            }
        }

        // Calculate size & quality
        $sizeKB = $image->getSize() / 1024;
        $quality = $this->getQuality($image);
        $filename = uniqid();

        // Decide encoder & extension
        if ($sizeKB > 500) {
            // Force WebP for large images
            $path = $folder . '/' . $filename . '.webp';
            $encoder = new WebpEncoder($quality);
        } else {
            $ext = strtolower($image->getClientOriginalExtension());
            $path = $folder . '/' . $filename . '.' . $ext;
            $encoder = match ($ext) {
                'jpg', 'jpeg' => new JpegEncoder($quality),
                'png' => new PngEncoder(),
                'webp' => new WebpEncoder($quality),
                default => new AutoEncoder($quality),
            };
        }

        Storage::disk($this->disk)->put($path, $img->encode($encoder));
        return $path;
    }

    /**
     * Update an image by replacing the old one.
     */
    public function update(
        UploadedFile $image,
        ?string $oldPath = null,
        string $folder = 'images',
        ?int $width = null,
        ?string $watermark = null
    ): string {
        if ($oldPath) {
            $this->delete($oldPath);
        }
        return $this->store($image, $folder, $width, $watermark);
    }

    /**
     * Delete an image if it exists.
     */
    public function delete(?string $path): bool
    {
        return $path && Storage::disk($this->disk)->delete($path);
    }

    /**
     * Get the public URL for a stored image.
     */
    public function url(?string $path): ?string
    {
        return $path ? Storage::disk($this->disk)->url($path) : null;
    }

    /**
     * Calculate quality dynamically (size + format only).
     */
    protected function getQuality(UploadedFile $image): int
    {
        $size = $image->getSize() / 1024;
        $ext = strtolower($image->getClientOriginalExtension());

        // Base quality from file size
        $quality = match (true) {
            $size > 2048 => 40,
            $size > 1024 => 50,
            $size > 500 => 65,
            $size > 200 => 75,
            default => 85,
        };

        // Adjust for format
        $quality = match ($ext) {
            'png'  => min(90, $quality + 5),
            'webp' => max(50, $quality - 5),
            default => $quality,
        };

        return max(30, min(95, $quality)); // enforce safe range
    }

    /**
     * Get site logo path for watermark.
     */
    protected function getLogo(): ?string
    {
        $setting = SiteSetting::first();
        return $setting?->logo_path
            ? storage_path('app/public/' . $setting->logo_path)
            : null;
    }
}
