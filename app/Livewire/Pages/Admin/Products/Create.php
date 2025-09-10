<?php

namespace App\Livewire\Pages\Admin\Products;

use App\Models\Product;
use App\Services\ImageService;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public int $product_category_id;
    public int $product_brand_id;
    public string $name = '';
    public string $slug = '';
    public ?string $series = null;
    public array $available_series = [];
    public ?string $sku = null;
    public ?string $short_description = null;
    public ?string $description = null;
    public float $price = 0;
    public float $discount = 0;
    public string $discount_type = 'flat';
    public int $stock = 0;
    public $image;
    public $gallery_images = [];
    public string $status = 'draft';
    public string $highlight = 'new';

    public ?float $weight = null, $length = null, $width = null, $height = null;

    public ?array $options = null;
    public ?array $variations = null;

    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;

    protected ImageService $imageService;

    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    protected function rules(): array
    {
        return [
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'product_brand_id' => ['nullable', 'exists:product_brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku'],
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

    public function loadSeries($id)
    {
        $brand = \App\Models\ProductBrand::find($id);

        $this->available_series = $brand && $brand->series
            ? json_decode($brand->series, true)
            : [];

        $this->series = null;
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            // Handle main product image using ImageService
            if ($this->image) {
                // Pass true to enable watermark
                $validated['image'] = $this->imageService->store($this->image, 'products', null, true);
            } else {
                $validated['image'] = null;
            }

            // Handle gallery images using ImageService
            if ($this->gallery_images && is_array($this->gallery_images)) {
                $galleryPaths = [];
                foreach ($this->gallery_images as $galleryImage) {
                    if ($galleryImage) {
                        // Pass true to enable watermark for gallery too
                        $galleryPaths[] = $this->imageService->store($galleryImage, 'products/gallery', null, true);
                    }
                }
                $validated['gallery_images'] = !empty($galleryPaths) ? $galleryPaths : null;
            } else {
                $validated['gallery_images'] = null;
            }

            // Handle attributes, options, variations
            $validated['options'] = $this->options ?: null;
            $validated['variations'] = $this->variations ?: null;

            Product::create($validated);

            session()->flash('success', 'Product created successfully!');

            return redirect()->route('admin.products.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the highlighted errors and try again.',
            ]);
            // Re-throw so Livewire still highlights fields
            throw $e;
        } catch (\Throwable $e) {
            // Clean up uploaded images if product creation fails
            if (!empty($validated['image'])) {
                $this->imageService->delete($validated['image']);
            }

            if (!empty($validated['gallery_images']) && is_array($validated['gallery_images'])) {
                foreach ($validated['gallery_images'] as $galleryPath) {
                    $this->imageService->delete($galleryPath);
                }
            }

            Log::error('Product creation failed', [
                'name' => $this->name,
                'slug' => $this->slug,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while creating the product. Please try again.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.pages.admin.products.create');
    }
}
