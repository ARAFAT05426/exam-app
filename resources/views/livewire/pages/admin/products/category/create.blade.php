<?php

use App\Models\ProductCategory;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $slug = '';
    public $image = null;
    public ?string $description = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public string $status = 'active';

    public function mount() {}

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:product_categories,slug'],
            'image' => ['nullable', 'image', 'max:3584'], // max:3072 means 2MB
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'draft'])],
        ];
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            if ($this->image) {
                $validated['image'] = $this->image->store('product_categories', 'public');
            }

            ProductCategory::create($validated);

            session()->flash('success', 'Product category created successfully!');
            return redirect()->route('admin.categories.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            if (!empty($validated['image'] ?? null)) {
                Storage::disk('public')->delete($validated['image']);
            }

            \Log::error('Product category creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while creating the category. Please try again.',
            ]);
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
        {{-- Basic Info --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">Category Info</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Name" model="name" :required="true" :error="$errors->first('name')" />

                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true" :error="$errors->first('slug')" />

                <x-fields.select-field name="status" label="Status" model="status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" :required="true"
                    :error="$errors->first('status')" />

                <x-fields.upload-field name="image" label="Category Image" model="image" :maxSize="2 * 1024 * 1024"
                    accept="image/*" :error="$errors->first('image')" />

                <x-fields.textarea-field name="description" label="Description" model="description" rows="4"
                    class="col-span-1 md:col-span-2" :error="$errors->first('description')" />
            </div>
        </x-common.widget>

        {{-- SEO & Status --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">SEO & Status</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field class="col-span-1 md:col-span-2" name="meta_title" label="Meta Title"
                    model="meta_title" :error="$errors->first('meta_title')" />

                <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                    rows="3" :error="$errors->first('meta_description')" />

                <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords" rows="3"
                    :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Category
        </button>
    </form>
</section>
