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

    public function store(
        UploadedFile $image,
        string $folder = 'images',
        ?int $maxWidth = null,
        ?string $watermark = null
    ): string {
        $img = $this->image->read($image->getPathname());

        // Auto-resize if image is too big
        $maxWidth ??= 1920;
        if ($img->width() > $maxWidth) {
            $img->scale(width: $maxWidth);
        }

        // Watermark
        if ($watermark !== false) {
            $logoPath = $watermark ?: $this->getLogo();
            if ($logoPath && file_exists($logoPath)) {
                $logo = $this->image->read($logoPath);
                $logo->scale(width: min(150, (int)($img->width() * 0.075)));
                $img->place($logo, 'top-left', 10, 10);
            }
        }

        $sizeKB   = $image->getSize() / 1024;
        $quality  = $this->getQuality($sizeKB, $image->getClientOriginalExtension());
        $filename = uniqid();

        // Always prefer WebP (modern, smaller)
        $path    = $folder . '/' . $filename . '.webp';
        $encoder = new WebpEncoder($quality);

        // Store optimized file
        Storage::disk($this->disk)->put($path, $img->encode($encoder));

        return $path;
    }

    public function update(
        UploadedFile $image,
        ?string $oldPath = null,
        string $folder = 'images',
        ?int $maxWidth = null,
        ?string $watermark = null
    ): string {
        if ($oldPath) {
            $this->delete($oldPath);
        }
        return $this->store($image, $folder, $maxWidth, $watermark);
    }

    public function delete(?string $path): bool
    {
        return $path && Storage::disk($this->disk)->delete($path);
    }

    public function url(?string $path): ?string
    {
        return $path ? Storage::disk($this->disk)->url($path) : null;
    }

    protected function getQuality(float $sizeKB, string $ext): int
    {
        $ext = strtolower($ext);

        $quality = match (true) {
            $sizeKB > 4096 => 35, // >4MB
            $sizeKB > 2048 => 45, // >2MB
            $sizeKB > 1024 => 55, // >1MB
            $sizeKB > 500  => 65,
            $sizeKB > 200  => 75,
            default        => 85,
        };

        // Format adjustments
        return match ($ext) {
            'png'  => min(90, $quality + 5),
            'webp' => max(50, $quality - 5),
            default => $quality,
        };
    }

    protected function getLogo(): ?string
    {
        $setting = SiteSetting::first();
        return $setting?->logo_path
            ? storage_path('app/public/' . $setting->logo_path)
            : null;
    }
}
