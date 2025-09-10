<?php

namespace App\Livewire\Pages\Admin\Products;

use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Product $product;

    public ?int $product_category_id = null;
    public ?int $product_brand_id = null;
    public ?string $name = '';
    public ?string $slug = '';
    public ?string $sku = null;
    public ?string $series = null;
    public array $available_series = [];
    public ?string $short_description = null;
    public ?string $description = null;
    public ?float $price = 0;
    public ?float $discount = 0;
    public ?string $discount_type = 'flat';
    public ?int $stock = 0;
    public $image; // for new upload
    public $gallery_images = []; // for new uploads
    public ?string $status = 'draft';
    public ?string $highlight = 'new';

    public ?float $weight = null, $length = null, $width = null, $height = null;
    public ?array $options = null;
    public ?array $variations = null;

    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;

    // For tracking existing images
    public ?string $existing_image = null;
    public array $existing_gallery_images = [];

    protected ImageService $imageService;

    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    public function mount(Product $product)
    {
        $this->product = $product;

        // Fill all properties from the product model
        $this->product_category_id = $product->product_category_id;
        $this->product_brand_id = $product->product_brand_id;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->sku = $product->sku;
        $this->series = $product->series ?? null;

        // Initialize available_series based on brand
        if ($this->product_brand_id) {
            $brand = \App\Models\ProductBrand::find($this->product_brand_id);
            $this->available_series = $brand && $brand->series
                ? json_decode($brand->series, true)
                : [];
        }

        $this->short_description = $product->short_description;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->discount = $product->discount;
        $this->discount_type = $product->discount_type;
        $this->stock = $product->stock;
        $this->status = $product->status;
        $this->highlight = $product->highlight;
        $this->weight = $product->weight;
        $this->length = $product->length;
        $this->width = $product->width;
        $this->height = $product->height;

        // Handle JSON fields
        $this->options = $product->options ?: [];
        $this->variations = $product->variations ?: [];

        // SEO fields
        $this->meta_title = $product->meta_title;
        $this->meta_description = $product->meta_description;
        $this->meta_keywords = $product->meta_keywords;

        // Existing images
        $this->existing_image = $product->image;
        $this->existing_gallery_images = $product->gallery_images ?: [];
    }

    protected function rules(): array
    {
        return [
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'product_brand_id' => ['nullable', 'exists:product_brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products')->ignore($this->product->id)],
            'sku' => ['nullable', 'string', 'max:255', Rule::unique('products')->ignore($this->product->id)],
            'series' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['required', 'numeric', 'min:0'],
            'discount_type' => ['required', Rule::in(['flat', 'percent'])],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584'],
            'gallery_images.*' => ['nullable', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584'],
            'status' => ['required', Rule::in(['active', 'draft', 'out_of_stock'])],
            'highlight' => ['required', Rule::in(['featured', 'new', 'bestseller'])],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'length' => ['nullable', 'numeric', 'min:0'],
            'width' => ['nullable', 'numeric', 'min:0'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'options' => ['nullable', 'array'],
            'variations' => ['nullable', 'array'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
        ];
    }

    /**
     * Instant main image update
     */
    public function updatedImage(): void
    {
        if ($this->image instanceof UploadedFile) {
            try {
                $this->validate(['image' => ['required', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584']]);

                // Pass true for watermark
                $path = $this->imageService->update(
                    $this->image,
                    $this->product->image,
                    'products',
                    null,
                    true
                );

                $this->product->update(['image' => $path]);
                $this->existing_image = $path;

                $this->reset(['image']);
            } catch (\Throwable $e) {
                Log::error('Instant product image update failed', [
                    'product_id' => $this->product->id,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $this->reset(['image']);
            }
        }
    }

    /**
     * Instant gallery images update
     */
    public function updatedGalleryImages(): void
    {
        if (!empty($this->gallery_images) && is_array($this->gallery_images)) {
            try {
                $this->validate(['gallery_images.*' => ['required', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584']]);

                $newImages = [];
                foreach ($this->gallery_images as $galleryImage) {
                    if ($galleryImage instanceof UploadedFile) {
                        // Pass true for watermark
                        $path = $this->imageService->store(
                            $galleryImage,
                            'products/gallery',
                            null,
                            true
                        );
                        $newImages[] = $path;
                    }
                }

                if (!empty($newImages)) {
                    // Merge with existing gallery images
                    $allGalleryImages = array_merge($this->existing_gallery_images, $newImages);

                    $this->product->update(['gallery_images' => $allGalleryImages]);
                    $this->existing_gallery_images = $allGalleryImages;

                    $this->reset(['gallery_images']);
                }
            } catch (\Throwable $e) {
                Log::error('Instant product gallery images update failed', [
                    'product_id' => $this->product->id,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $this->reset(['gallery_images']);
            }
        }
    }


    public function loadSeries($id)
    {
        $brand = \App\Models\ProductBrand::find($id);

        $this->available_series = $brand && $brand->series
            ? json_decode($brand->series, true)
            : [];

        $this->series = null;
    }

    public function removeGallery($index): void
    {
        try {
            if (isset($this->existing_gallery_images[$index])) {
                $imagePath = $this->existing_gallery_images[$index];

                // Delete the file using ImageService
                $this->imageService->delete($imagePath);

                // Remove from array and reindex
                unset($this->existing_gallery_images[$index]);
                $this->existing_gallery_images = array_values($this->existing_gallery_images);

                // Update the product immediately
                $this->product->update(['gallery_images' => $this->existing_gallery_images]);
            }
            // Remove from new uploads array (if any)
            elseif (isset($this->gallery_images[$index])) {
                unset($this->gallery_images[$index]);
                $this->gallery_images = array_values($this->gallery_images);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to remove product gallery image', [
                'product_id' => $this->product->id,
                'index' => $index,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function update(): void
    {
        try {
            $validated = $this->validate();

            // Remove image fields from validation since they're handled instantly
            unset($validated['image'], $validated['gallery_images']);

            // Keep existing images as they are (already updated instantly)
            $validated['image'] = $this->existing_image;
            $validated['gallery_images'] = $this->existing_gallery_images;

            // Handle JSON fields
            $validated['options'] = $this->options ?: null;
            $validated['variations'] = $this->variations ?: null;

            $this->product->update($validated);

            session()->flash('success', 'Product updated successfully!');

            redirect()->route('admin.products.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Product update failed', [
                'product_id' => $this->product->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Failed to update product. Please try again.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.pages.admin.products.edit');
    }
}
