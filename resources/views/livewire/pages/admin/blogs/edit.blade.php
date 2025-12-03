<?php

use App\Models\Blog;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

new class extends Component {
    use WithFileUploads;

    public Blog $blog;

    // Basic blog info
    public string $title = '';
    public string $slug = '';
    public string $excerpt = '';
    public string $content = '';
    public string $status = 'active';
    public int $read_time = 0;

    // Media - using strings for media picker paths instead of file uploads
    public ?string $featured_image = null;
    public ?string $og_image = null;
    public ?string $twitter_image = null;
    public array $gallery = [];

    // SEO fields
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public ?string $canonical_url = null;
    public string $meta_robots = 'index,follow';

    // Open Graph (Social Media SEO)
    public string $og_type = 'article';
    public ?string $og_title = null;
    public ?string $og_description = null;

    // Twitter Card Info
    public string $twitter_card = 'summary_large_image';
    public ?string $twitter_title = null;
    public ?string $twitter_description = null;

    protected ImageService $imageService;

    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    public function mount(Blog $blog): void
    {
        $this->blog = $blog;

        // Basic info
        $this->title = $blog->title;
        $this->slug = $blog->slug;
        $this->excerpt = $blog->excerpt ?? '';
        $this->content = $blog->content;
        $this->status = $blog->status;
        $this->read_time = $blog->read_time;

        // Media - using media picker paths
        $this->featured_image = $blog->featured_image;
        $this->og_image = $blog->og_image;
        $this->twitter_image = $blog->twitter_image;
        $this->gallery = is_array($blog->gallery) ? $blog->gallery : json_decode($blog->gallery ?? '[]', true) ?? [];

        // SEO
        $this->meta_title = $blog->meta_title;
        $this->meta_description = $blog->meta_description;
        $this->meta_keywords = $blog->meta_keywords;
        $this->canonical_url = $blog->canonical_url;
        $this->meta_robots = $blog->meta_robots ?? 'index,follow';

        // Open Graph
        $this->og_type = $blog->og_type ?? 'article';
        $this->og_title = $blog->og_title;
        $this->og_description = $blog->og_description;

        // Twitter Card
        $this->twitter_card = $blog->twitter_card ?? 'summary_large_image';
        $this->twitter_title = $blog->twitter_title;
        $this->twitter_description = $blog->twitter_description;
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blogs', 'slug')->ignore($this->blog->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', 'max:20', Rule::in(['active', 'draft'])],
            'read_time' => ['required', 'integer', 'min:0'],

            // Media - using string validation for media picker paths
            'featured_image' => ['nullable', 'string'],
            'og_image' => ['nullable', 'string'],
            'twitter_image' => ['nullable', 'string'],
            'gallery' => ['nullable', 'array'],

            // SEO
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'canonical_url' => ['nullable', 'string', 'url', 'max:255'],
            'meta_robots' => ['nullable', 'string', Rule::in(['index,follow', 'noindex,nofollow', 'index,nofollow', 'noindex,follow'])],

            // Open Graph
            'og_type' => ['nullable', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string'],

            // Twitter Card
            'twitter_card' => ['nullable', 'string', 'max:255'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string'],
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Handle gallery as JSON for storage
            if (isset($validated['gallery']) && is_array($validated['gallery'])) {
                $validated['gallery'] = json_encode($validated['gallery']);
            }

            $this->blog->update($validated);

            session()->flash('success', 'Blog post updated successfully!');
            return redirect()->route('admin.blogs.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Failed to update blog', [
                'blog_id' => $this->blog->id,
                'message' => $e->getMessage(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Failed to update blog post. Please try again.',
            ]);
        }
    }
}; ?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        {{-- Blog Information --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Blog Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field class="md:col-span-2" name="title" label="Blog Title" model="title"
                    :error="$errors->first('title')" :required="true" />
                <x-fields.text-field class="md:col-span-2" name="slug" label="Slug" model="slug"
                    :disabled="true" :required="true" :error="$errors->first('slug')" />

                <x-fields.textarea-field class="md:col-span-2" name="excerpt" label="Excerpt" model="excerpt"
                    rows="3" placeholder="A brief summary of the blog post." :error="$errors->first('excerpt')" />

                {{-- Media Picker for Featured Image --}}
                <x-fields.media-picker class="md:col-span-2" name="featured_image"
                    label="Featured Image (1200x630px recommended)" model="featured_image" accept="image/*"
                    :error="$errors->first('featured_image')" />

                <x-fields.select-field name="status" label="Status" model="status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" :required="true"
                    :error="$errors->first('status')" />

                <x-fields.numeric-field class="md:col-span-2" name="read_time" label="Read Time (minutes)"
                    type="number" model="read_time" min="0" :required="true" :error="$errors->first('read_time')" />
            </div>
        </x-common.widget>

        {{-- Gallery --}}
        {{-- <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Gallery</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5">
                <x-fields.media-picker name="gallery" label="Gallery Images" model="gallery" :multiple="true"
                    accept="image/*" :error="$errors->first('gallery')" />
            </div>
        </x-common.widget> --}}

        {{-- Content --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Content</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5">
                <x-fields.rich-field name="content" label="Blog Content" model="content" rows="10"
                    :required="true" :error="$errors->first('content')" />
            </div>
        </x-common.widget>

        {{-- SEO & Content --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">SEO & Meta Tags</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="meta_title" label="Meta Title" model="meta_title" :error="$errors->first('meta_title')" />

                <x-fields.text-field name="canonical_url" label="Canonical URL" model="canonical_url" type="url"
                    :error="$errors->first('canonical_url')" />

                <x-fields.select-field class="col-span-1 md:col-span-2" name="meta_robots" label="Meta Robots"
                    model="meta_robots" :options="[
                        ['value' => 'index,follow', 'label' => 'Index, Follow'],
                        ['value' => 'noindex,nofollow', 'label' => 'No Index, No Follow'],
                        ['value' => 'index,nofollow', 'label' => 'Index, No Follow'],
                        ['value' => 'noindex,follow', 'label' => 'No Index, Follow'],
                    ]" :error="$errors->first('meta_robots')" />

                <x-fields.textarea-field name="meta_description" label="Meta Description" model="meta_description"
                    rows="3" :error="$errors->first('meta_description')" />

                <x-fields.textarea-field name="meta_keywords" label="Meta Keywords" model="meta_keywords" rows="3"
                    :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        {{-- Open Graph --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Open Graph (Social Media)</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="og_type" label="OG Type" model="og_type" :options="[['value' => 'website', 'label' => 'Website'], ['value' => 'article', 'label' => 'Article']]"
                    :error="$errors->first('og_type')" />

                <x-fields.text-field name="og_title" label="OG Title" model="og_title" :error="$errors->first('og_title')" />

                {{-- Media Picker for OG Image --}}
                <x-fields.media-picker class="col-span-1 md:col-span-2" name="og_image"
                    label="OG Image (1200x630px recommended)" model="og_image" accept="image/*" :error="$errors->first('og_image')" />

                <x-fields.textarea-field class="col-span-1 md:col-span-2" name="og_description" label="OG Description"
                    model="og_description" rows="3" :error="$errors->first('og_description')" />
            </div>
        </x-common.widget>

        {{-- Twitter Card --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Twitter Card</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="twitter_card" label="Twitter Card Type" model="twitter_card"
                    :options="[
                        ['value' => 'summary_large_image', 'label' => 'Summary Large Image'],
                        ['value' => 'summary', 'label' => 'Summary'],
                    ]" :error="$errors->first('twitter_card')" />

                <x-fields.text-field name="twitter_title" label="Twitter Title" model="twitter_title"
                    :error="$errors->first('twitter_title')" />

                {{-- Media Picker for Twitter Image --}}
                <x-fields.media-picker class="col-span-1 md:col-span-2" name="twitter_image"
                    label="Twitter Image (1200x675px recommended)" model="twitter_image" accept="image/*"
                    :error="$errors->first('twitter_image')" />

                <x-fields.textarea-field class="col-span-1 md:col-span-2" name="twitter_description"
                    label="Twitter Description" model="twitter_description" rows="3" :error="$errors->first('twitter_description')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Update Blog Post
        </button>
    </form>
</section>
