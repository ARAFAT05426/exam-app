<?php

namespace App\Livewire\Pages\Admin\Products;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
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
    public $image;
    public $gallery_images = [];
    public ?string $status = 'draft';
    public ?string $highlight = 'new';

    public ?float $weight = null, $length = null, $width = null, $height = null;

    public ?array $product_attributes = null;
    public ?array $options = null;
    public ?array $variations = null;

    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;

    public $existing_image;
    public $existing_gallery_images = [];

    public function mount(Product $product)
    {
        $this->product = $product;

        // dd($product);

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
        $this->product_attributes = $product->attributes ? $product->attributes : [];
        $this->options = $product->options ? $product->options : [];
        $this->variations = $product->variations ? $product->variations : [];

        // SEO fields
        $this->meta_title = $product->meta_title;
        $this->meta_description = $product->meta_description;
        $this->meta_keywords = $product->meta_keywords;

        // Existing images
        $this->existing_image = $product->image;
        $this->existing_gallery_images = $product->gallery_images ? $product->gallery_images : [];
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
            'image' => ['nullable', 'image', 'max:3584'],
            'gallery_images.*' => ['nullable', 'image', 'max:3584'],
            'status' => ['required', Rule::in(['active', 'draft', 'out_of_stock'])],
            'highlight' => ['required', Rule::in(['featured', 'new', 'bestseller'])],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'length' => ['nullable', 'numeric', 'min:0'],
            'width' => ['nullable', 'numeric', 'min:0'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'product_attributes' => ['nullable', 'array'],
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

    public function addAttribute()
    {
        $this->product_attributes[] = ['name' => '', 'value' => ''];
    }

    public function removeAttribute($index)
    {
        unset($this->product_attributes[$index]);
        $this->product_attributes = array_values($this->product_attributes);
    }

    public function removeGallery($index): void
    {
        if (isset($this->existing_gallery_images[$index])) {
            Storage::disk('public')->delete($this->existing_gallery_images[$index]);
            unset($this->existing_gallery_images[$index]);
            $this->existing_gallery_images = array_values($this->existing_gallery_images);
        } elseif (isset($this->gallery_images[$index])) {
            unset($this->gallery_images[$index]);
            $this->gallery_images = array_values($this->gallery_images);
        }
    }

    public function update(): void
    {
        $validated = $this->validate();

        try {
            // Image
            if ($this->image) {
                if ($this->existing_image) {
                    Storage::disk('public')->delete($this->existing_image);
                }
                $validated['image'] = $this->image->store('products', 'public');
            } else {
                $validated['image'] = $this->existing_image;
            }

            // Gallery
            $newGalleryImages = collect($this->gallery_images)
                ->map(fn($img) => $img->store('products/gallery', 'public'))
                ->all();

            $validated['gallery_images'] = array_merge(
                $this->existing_gallery_images,
                $newGalleryImages
            );

            // JSON fields
            $validated['attributes'] = $this->product_attributes ? $this->product_attributes : null;
            $validated['options'] = $this->options ? $this->options : null;
            $validated['variations'] = $this->variations ? $this->variations : null;

            $this->product->update($validated);

            session()->flash('success', 'Product updated successfully!');

            redirect()->route('admin.products.index');
        } catch (\Exception $e) {
            // Cleanup
            if (!empty($newGalleryImages)) {
                foreach ($newGalleryImages as $img) {
                    Storage::disk('public')->delete($img);
                }
            }

            $this->dispatch('alert', ['type' => 'error', 'message' => 'Failed to update.']);
        }
    }

    public function render()
    {
        return view('livewire.pages.admin.products.edit');
    }
}
