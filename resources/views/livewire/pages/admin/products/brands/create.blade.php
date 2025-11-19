<?php

use App\Models\ProductBrand;
use App\Services\ImageService;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

new class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $slug = '';
    public $logo = null;
    public ?string $website = null;
    public ?string $description = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public string $status = 'active';
    public array $series = []; // New series field
    public int $sort_order = 0; // Add sort_order if you want it editable

    protected ImageService $imageService;

    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('product_brands', 'slug')],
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

    public function save()
    {
        $validated = [];

        try {
            $validated = $this->validate();

            // Handle logo upload using ImageService
            if ($this->logo) {
                $validated['logo'] = $this->imageService->store($this->logo, 'product_brands');
            } else {
                $validated['logo'] = null;
            }

            // JSON encode series array before saving
            $validated['series'] = json_encode($this->series);

            // Provide a default for sort_order if not set
            if (!isset($validated['sort_order'])) {
                $validated['sort_order'] = 0;
            }

            ProductBrand::create($validated);

            session()->flash('success', 'Brand created successfully!');
            return redirect()->route('admin.brands.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            // Delete uploaded logo if exists and an error occurs
            if (!empty($validated['logo'] ?? null)) {
                $this->imageService->delete($validated['logo']);
            }

            Log::error('Brand creation failed', [
                'name' => $this->name,
                'slug' => $this->slug,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong. Please try again later.',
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

    <form wire:submit.prevent="save" enctype="multipart/form-data">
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
                    accept="image/*" :required="true" :error="$errors->first('logo')" />

                <x-fields.numeric-field name="sort_order" label="Sort Order" model="sort_order" :error="$errors->first('sort_order')" />

                <x-fields.tag-input class="col-span-1 md:col-span-2" name="series" label="Series" model="series"
                    placeholder="Add series (press Enter to add multiple)" :error="$errors->first('series')" />

                <x-fields.textarea-field name="description" label="Description" model="description" rows="4"
                    class="col-span-1 md:col-span-2" :error="$errors->first('description')" />
            </div>
        </x-common.widget>

        {{-- SEO & Settings --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">SEO & Status</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field class="col-span-1 md:col-span-2" name="meta_title" label="Meta Title"
                    model="meta_title" :required="true" :error="$errors->first('meta_title')" />

                <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                    rows="3" :required="true" :error="$errors->first('meta_description')" />

                <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords" rows="3"
                    :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Brand
        </button>
    </form>
</section>
