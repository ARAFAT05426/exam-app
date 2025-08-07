<?php

use App\Models\ProductCategory;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;

new class extends Component {
    use WithFileUploads;

    public ProductCategory $category;

    public ?int $parent_id = null;
    public string $name = '';
    public string $slug = '';
    public $image;
    public ?string $description = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public string $status = 'active';

    public ?string $existing_image = null;

    public function mount(ProductCategory $category): void
    {
        $this->category = $category;

        $this->parent_id = $category->parent_id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->description = $category->description;
        $this->meta_title = $category->meta_title;
        $this->meta_description = $category->meta_description;
        $this->meta_keywords = $category->meta_keywords;
        $this->status = $category->status;
        $this->existing_image = $category->image;
    }

    protected function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('product_categories', 'slug')->ignore($this->category->id)],
            'image' => ['nullable', 'image', 'max:2048'],
            'description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'draft'])],
        ];
    }

    public function update()
    {
    $validated = $this->validate();

    try {
        if ($this->image) {
            // Delete old image if it exists
            if ($this->category->image && \Storage::disk('public')->exists($this->category->image)) {
                \Storage::disk('public')->delete($this->category->image);
            }

            // Store new image
            $validated['image'] = $this->image->store('product_categories', 'public');
        } else {
            // Prevent overwriting existing image with null
            unset($validated['image']);
        }

        $this->category->update($validated);

        session()->flash('success', 'Product category updated successfully!');
        return redirect()->route('admin.categories.index');
    } catch (\Throwable $e) {
        \Log::error('Product category update failed', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        session()->flash('error', 'Something went wrong while updating the category. Please try again.');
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

    <form wire:submit.prevent="update" enctype="multipart/form-data">
        {{-- Basic Info --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Category Info</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.select-field name="parent_id" label="Parent Category (optional)" model="parent_id" :value="$parent_id"
                    :options="App\Models\ProductCategory::whereNull('parent_id')
                        ->where('id', '!=', $category->id)
                        ->pluck('name', 'id')
                        ->map(fn($name, $id) => ['label' => $name, 'value' => $id])
                        ->values()
                        ->toArray()" :error="$errors->first('parent_id')" />

                <x-fields.text-field name="name" label="Name" model="name" :required="true" :error="$errors->first('name')" />

                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true" :error="$errors->first('slug')" />

                <x-fields.select-field name="status" label="Status" model="status" :value="$status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]"
                    :required="true" :error="$errors->first('status')" />

                <x-fields.upload-field class="col-span-2" name="image" label="Category Image" model="image" :maxSize="2 * 1024 * 1024"
                    accept="image/*" :error="$errors->first('image')" />

                @if ($existing_image)
                    <img src="{{ Storage::url($existing_image) }}" class="mt-1.5 col-span-2 w-auto h-40" alt="Site Logo">
                @endif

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
                <x-fields.text-field class="col-span-2" name="meta_title" label="Meta Title" model="meta_title" :required="true" :error="$errors->first('meta_title')" />

                <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                    rows="3" :required="true" :error="$errors->first('meta_description')" />

                <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords" rows="3"
                    :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="mt-2.5 w-full btn-primary px-5 py-3.5">
            Update Category
        </button>
    </form>
</section>
