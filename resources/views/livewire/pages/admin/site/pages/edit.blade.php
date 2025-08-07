<?php

use App\Models\Page;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Http\UploadedFile;

new class extends Component {
    use WithFileUploads;

    public Page $page;

    public string $name = '';
    public string $slug = '';
    public ?string $content = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public ?string $canonical_url = null;
    public ?string $og_title = null;
    public ?string $og_description = null;
    public $og_image = null; // file upload object

    public function mount(Page $page)
    {
        $this->page = $page;

        $this->name = $page->name;
        $this->slug = $page->slug;
        $this->content = $page->content;
        $this->meta_title = $page->meta_title;
        $this->meta_description = $page->meta_description;
        $this->meta_keywords = $page->meta_keywords;
        $this->canonical_url = $page->canonical_url;
        $this->og_title = $page->og_title;
        $this->og_description = $page->og_description;
        $this->og_image = null; // for upload only
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($this->page->id)],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'canonical_url' => ['nullable', 'url'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string'],
            'og_image' => ['nullable', 'image', 'max:2048'], // 2MB
        ];
    }

    public function update()
    {
        $validated = $this->validate();

        if ($this->og_image instanceof UploadedFile) {
            // delete old image if it exists
            if ($this->page->og_image && \Storage::disk('public')->exists($this->page->og_image)) {
                \Storage::disk('public')->delete($this->page->og_image);
            }

            // store new image
            $validated['og_image'] = $this->og_image->store('og_images', 'public');
        } else {
            // don't overwrite existing image if none is uploaded
            unset($validated['og_image']);
        }

        $this->page->update($validated);

        session()->flash('success', 'Page updated successfully!');
        return redirect()->route('site.pages.index');
        try {
        } catch (\Throwable $e) {
            \Log::error('Failed to update page', [
                'id' => $this->page->id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Failed to update page. Please try again.');
        }
    }
};

?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Edit Page</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Page Name" model="name" :required="true" :error="$errors->first('name')" />
                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true" :error="$errors->first('slug')" />

                <div class="col-span-2">
                    <x-fields.rich-field name="content" label="Content" model="content" :value="$content"
                        :error="$errors->first('content')" />
                </div>
            </div>
        </x-common.widget>

        {{-- SEO --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">SEO Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.text-field name="meta_title" label="Meta Title" model="meta_title" :error="$errors->first('meta_title')" />
                <x-fields.text-field name="canonical_url" label="Canonical URL" model="canonical_url" type="url"
                    :error="$errors->first('canonical_url')" />

                <div class="col-span-2">
                    <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                        rows="3" :error="$errors->first('meta_description')" />
                </div>
                <div class="col-span-2">
                    <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords"
                        rows="2" :error="$errors->first('meta_keywords')" />
                </div>
            </div>
        </x-common.widget>

        {{-- Social Meta --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Social Meta</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.text-field name="og_title" label="OG Title" model="og_title" :error="$errors->first('og_title')" />
                <x-fields.upload-field name="og_image" label="OG Image" model="og_image" :maxSize="2 * 1024 * 1024"
                    accept="image/*" :required="false" :error="$errors->first('og_image')" />

                <div class="col-span-2 space-y-2.5">
                    @if ($page?->og_image)
                        <img src="{{ Storage::url($page->og_image) }}" alt="OG Image" loading="lazy"
                            class="w-full max-h-96 rounded-sm" />
                    @endif
                    <x-fields.textarea-field name="og_description" label="OG Description" model="og_description"
                        rows="3" :error="$errors->first('og_description')" />
                </div>
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="mt-3.5 w-full btn-primary px-5 py-3.5">
            Update Page
        </button>
    </form>
</section>
