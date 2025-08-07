<?php

use App\Models\ProductBrand;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;

new class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $slug = '';
    public $logo;
    public ?string $website = null;
    public ?string $description = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:product_brands,slug'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'website' => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'draft'])],
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            if ($this->logo) {
                $validated['logo'] = $this->logo->store('product_brands', 'public');
            }

            ProductBrand::create($validated);

            session()->flash('success', 'Brand created successfully!');
            return redirect()->route('admin.brands.index');
        } catch (\Throwable $e) {
            \Log::error('Brand creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            session()->flash('error', 'Something went wrong while creating the brand. Please try again.');
        }
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="save" enctype="multipart/form-data">
        {{-- Brand Info --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Brand Info</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Brand Name" model="name" :required="true"
                    :error="$errors->first('name')" />

                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true" :error="$errors->first('slug')" />

                <x-fields.upload-field name="logo" label="Brand Logo" model="logo" :maxSize="2 * 1024 * 1024"
                    accept="image/*" :required="true" :error="$errors->first('logo')" />

                <x-fields.text-field name="website" label="Website (optional)" model="website" :error="$errors->first('website')" />

                <x-fields.select-field class="col-span-2" name="status" label="Status" model="status"
                    :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" :required="true" :error="$errors->first('status')" />

                <x-fields.textarea-field name="description" label="Description" model="description" rows="4"
                    class="col-span-2" :error="$errors->first('description')" />
            </div>
        </x-common.widget>

        {{-- SEO & Settings --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">SEO & Status</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.text-field class="col-span-2" name="meta_title" label="Meta Title" model="meta_title"
                    :required="true" :error="$errors->first('meta_title')" />

                <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                    rows="3" :required="true" :error="$errors->first('meta_description')" />

                <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords" rows="3"
                    :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="mt-2.5 w-full btn-primary px-5 py-3.5">
            Create Brand
        </button>
    </form>
</section>
