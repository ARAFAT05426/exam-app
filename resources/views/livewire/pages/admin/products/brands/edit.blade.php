<?php

use App\Models\ProductBrand;
use App\Services\ImageService;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

new class extends Component {
    use WithFileUploads;

    public ProductBrand $brand;

    public string $name = '';
    public string $slug = '';
    public $logo = null; // for new upload
    public ?string $website = null;
    public ?string $description = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public string $status = 'active';
    public array $series = []; // Add series field
    public int $sort_order = 0; // Add sort_order field

    public ?string $existing_logo = null; // for tracking existing logo

    protected ImageService $imageService;

    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    public function mount(ProductBrand $brand): void
    {
        $this->brand = $brand;

        $this->name = $brand->name;
        $this->slug = $brand->slug;
        $this->existing_logo = $brand->logo;
        $this->website = $brand->website;
        $this->description = $brand->description;
        $this->meta_title = $brand->meta_title;
        $this->meta_description = $brand->meta_description;
        $this->meta_keywords = $brand->meta_keywords;
        $this->status = $brand->status;

        // Handle series field - decode JSON to array
        $this->series = $brand->series ? json_decode($brand->series, true) : [];
        $this->sort_order = $brand->sort_order ?? 0;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('product_brands', 'slug')->ignore($this->brand->id)],
            'logo' => ['nullable', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584'],
            'website' => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'draft'])],
            'series' => ['nullable', 'array'],
            'series.*' => ['string'], // each series entry is a string
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:255'],
        ];
    }

    /**
     * Instant logo update
     */
    public function updatedLogo(): void
    {
        if ($this->logo instanceof UploadedFile) {
            try {
                $this->validate(['logo' => ['required', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584']]);

                $path = $this->imageService->update($this->logo, $this->brand->logo, 'product_brands');

                $this->brand->update(['logo' => $path]);
                $this->existing_logo = $path;

                $this->reset(['logo']);
            } catch (\Throwable $e) {
                Log::error('Instant brand logo update failed', [
                    'brand_id' => $this->brand->id,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $this->reset(['logo']);
            }
        }
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Remove logo from validation since it's handled instantly
            unset($validated['logo']);

            // JSON encode series array before saving
            $validated['series'] = json_encode($this->series);

            // Ensure sort_order has a default value
            if (!isset($validated['sort_order'])) {
                $validated['sort_order'] = 0;
            }

            $this->brand->update($validated);

            session()->flash('success', 'Brand updated successfully!');
            return redirect()->route('admin.brands.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Brand update failed', [
                'brand_id' => $this->brand->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while updating the brand. Please try again.',
            ]);
        }
    }
}; ?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update" enctype="multipart/form-data">
        {{-- Brand Info --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Brand Info</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Brand Name" model="name" :required="true"
                    :error="$errors->first('name')" />

                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true" :error="$errors->first('slug')" />

                <x-fields.text-field name="website" label="Website (optional)" model="website" :error="$errors->first('website')" />

                <x-fields.select-field name="status" label="Status" model="status" :value="$status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]"
                    :required="true" :error="$errors->first('status')" />

                <x-fields.upload-field name="logo" label="Brand Logo" model="logo" :maxSize="2 * 1024 * 1024"
                    accept="image/*" :error="$errors->first('logo')" />

                <x-fields.numeric-field name="sort_order" label="Sort Order" model="sort_order" :error="$errors->first('sort_order')" />

                @if ($existing_logo)
                    <img src="{{ Storage::url($existing_logo) }}" class="mt-1.5 col-span-1 md:col-span-2 w-auto h-40"
                        alt="Brand Logo">
                @endif

                <x-fields.tag-input class="col-span-1 md:col-span-2" name="series" label="Series" model="series"
                    placeholder="Add series (press Enter to add multiple)" :error="$errors->first('series')" />

                <x-fields.textarea-field name="description" label="Description" model="description" rows="4"
                    class="col-span-1 md:col-span-2" :error="$errors->first('description')" />
            </div>
        </x-common.widget>

        {{-- SEO & Status --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">SEO & Status</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field class="col-span-1 md:col-span-2" name="meta_title" label="Meta Title"
                    model="meta_title" :error="$errors->first('meta_title')" :required="true" />

                <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                    rows="3" :error="$errors->first('meta_description')" :required="true" />

                <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords" rows="3"
                    :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Brand
        </button>
    </form>
</section>
