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

    // Media
    public $featured_image = null; // temporary uploaded file
    public ?string $existing_featured_image = null;
    public $gallery = []; // For new uploads
    public array $existing_gallery_paths = []; // For existing images

    // SEO fields
    public string $meta_title = '';
    public string $meta_description = '';
    public string $meta_keywords = '';
    public string $canonical_url = '';
    public string $meta_robots = 'index,follow';

    // Open Graph (Social Media SEO)
    public string $og_type = 'article';
    public string $og_title = '';
    public string $og_description = '';
    public $og_image = null; // temporary uploaded file
    public ?string $existing_og_image = null;

    // Twitter Card Info
    public string $twitter_card = 'summary_large_image';
    public string $twitter_title = '';
    public string $twitter_description = '';
    public $twitter_image = null; // temporary uploaded file
    public ?string $existing_twitter_image = null;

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
        $this->excerpt = $blog->excerpt;
        $this->content = $blog->content;
        $this->status = $blog->status;
        $this->read_time = $blog->read_time;

        // Media
        $this->existing_featured_image = $blog->featured_image;
        $this->existing_gallery_paths = is_array($blog->gallery) ? $blog->gallery : json_decode($blog->gallery ?? '[]', true) ?? [];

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
        $this->existing_og_image = $blog->og_image;

        // Twitter Card
        $this->twitter_card = $blog->twitter_card ?? 'summary_large_image';
        $this->twitter_title = $blog->twitter_title;
        $this->twitter_description = $blog->twitter_description;
        $this->existing_twitter_image = $blog->twitter_image;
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

            // Media
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3584'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3584'],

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
            'og_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3584'],

            // Twitter Card
            'twitter_card' => ['nullable', 'string', 'max:255'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string'],
            'twitter_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3584'],
        ];
    }

    /**
     * Instant Featured Image update
     */
    public function updatedFeaturedImage(): void
    {
        if ($this->featured_image instanceof UploadedFile) {
            try {
                $this->validate(['featured_image' => ['required', 'mimes:jpeg,png,jpg,webp', 'max:3584']]);

                $path = $this->imageService->update($this->featured_image, $this->blog->featured_image, 'blogs');

                $this->blog->update(['featured_image' => $path]);
                $this->existing_featured_image = $path;

                $this->reset(['featured_image']);
            } catch (\Throwable $e) {
                Log::error('Instant featured image update failed', [
                    'blog_id' => $this->blog->id,
                    'message' => $e->getMessage(),
                ]);
                $this->reset(['featured_image']);
            }
        }
    }

    /**
     * Instant OG image update
     */
    public function updatedOgImage(): void
    {
        if ($this->og_image instanceof UploadedFile) {
            try {
                $this->validate(['og_image' => ['required', 'mimes:jpeg,png,jpg,webp', 'max:3584']]);

                $path = $this->imageService->update($this->og_image, $this->blog->og_image, 'blogs/og');

                $this->blog->update(['og_image' => $path]);
                $this->existing_og_image = $path;

                $this->reset(['og_image']);
            } catch (\Throwable $e) {
                Log::error('Instant OG image update failed', [
                    'blog_id' => $this->blog->id,
                    'message' => $e->getMessage(),
                ]);
                $this->reset(['og_image']);
            }
        }
    }

    /**
     * Instant Twitter image update
     */
    public function updatedTwitterImage(): void
    {
        if ($this->twitter_image instanceof UploadedFile) {
            try {
                $this->validate(['twitter_image' => ['required', 'mimes:jpeg,png,jpg,webp', 'max:3584']]);

                $path = $this->imageService->update($this->twitter_image, $this->blog->twitter_image, 'blogs/twitter');

                $this->blog->update(['twitter_image' => $path]);
                $this->existing_twitter_image = $path;

                $this->reset(['twitter_image']);
            } catch (\Throwable $e) {
                Log::error('Instant Twitter image update failed', [
                    'blog_id' => $this->blog->id,
                    'message' => $e->getMessage(),
                ]);
                $this->reset(['twitter_image']);
            }
        }
    }

    /**
     * Instant gallery image upload
     */
    public function updatedGallery(): void
    {
        if (!empty($this->gallery) && is_array($this->gallery)) {
            try {
                $this->validate(['gallery.*' => ['required', 'mimes:jpeg,png,jpg,webp', 'max:3584']]);

                $newPaths = [];
                foreach ($this->gallery as $image) {
                    if ($image instanceof UploadedFile) {
                        $path = $this->imageService->store($image, 'blogs/gallery');
                        $newPaths[] = $path;
                    }
                }

                if (!empty($newPaths)) {
                    $this->existing_gallery_paths = array_merge($this->existing_gallery_paths, $newPaths);
                    $this->blog->update(['gallery' => $this->existing_gallery_paths]);
                }

                $this->reset(['gallery']);
            } catch (\Throwable $e) {
                Log::error('Instant gallery image upload failed', [
                    'blog_id' => $this->blog->id,
                    'message' => $e->getMessage(),
                ]);
                $this->reset(['gallery']);
            }
        }
    }

    /**
     * Remove an image from the gallery
     */
    public function removeGalleryImage($index): void
    {
        try {
            if (isset($this->existing_gallery_paths[$index])) {
                $imagePath = $this->existing_gallery_paths[$index];
                $this->imageService->delete($imagePath);

                unset($this->existing_gallery_paths[$index]);
                $this->existing_gallery_paths = array_values($this->existing_gallery_paths);

                $this->blog->update(['gallery' => $this->existing_gallery_paths]);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to remove gallery image', [
                'blog_id' => $this->blog->id,
                'index' => $index,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Remove image fields from validation since they're handled instantly
            unset($validated['featured_image'], $validated['og_image'], $validated['twitter_image'], $validated['gallery']);

            // Keep existing gallery images as they are (already updated instantly)
            $validated['gallery'] = $this->existing_gallery_paths;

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

    <form wire:submit.prevent="update" enctype="multipart/form-data">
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

                <div class="space-y-2.5">
                    <x-fields.upload-field name="featured_image" label="Featured Image (1200x630px recommended)"
                        model="featured_image" accept="image/*" :error="$errors->first('featured_image')" />

                    @if ($blog?->featured_image)
                        <img src="{{ Storage::url($blog->featured_image) }}" alt="Current Featured Image" loading="lazy"
                            class=" mt-1.5 w-auto h-56" />
                    @endif
                </div>

                <x-fields.select-field name="status" label="Status" model="status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" :required="true"
                    :error="$errors->first('status')" />

                <x-fields.numeric-field class="md:col-span-2" name="read_time" label="Read Time (minutes)"
                    type="number" model="read_time" min="0" :required="true" :error="$errors->first('read_time')" />

            </div>
        </x-common.widget>

        {{-- Gallery --}}
        {{-- <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-open_Sans">Gallery</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5">
                <x-fields.upload-field name="gallery" label="Upload Gallery Images" model="gallery" :multiple="true"
                    accept="image/*" :error="$errors->first('gallery.*')" />

                @if (count($existing_gallery_paths) > 0)
                    <div class="mt-3.5">
                        <h4 class="text-sm font-medium mb-2">Uploaded Images:</h4>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($existing_gallery_paths as $index => $imagePath)
                                <div class="mt-1.5 relative group h-fit border-0.25">
                                    <img src="{{ Storage::disk('public')->url($imagePath) }}"
                                        class="w-auto h-20 object-cover rounded-xs">
                                    <button type="button" wire:click="removeGalleryImage({{ $index }})"
                                        class="absolute -top-1 -right-1 p-1.5 bg-red-500 text-white rounded-sm opacity-0 group-hover:opacity-100 transition-all">
                                        <x-icons.trash class="size-2.5" />
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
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

                <div class="col-span-1 md:col-span-2">
                    <x-fields.upload-field name="og_image" label="OG Image (1200x630px recommended)" model="og_image"
                        accept="image/*" :error="$errors->first('og_image')" />
                </div>

                <div class="col-span-2 space-y-2.5">
                    @if ($blog?->og_image)
                        <img src="{{ Storage::url($blog->og_image) }}" alt="Current OG Image" loading="lazy"
                            class="w-auto h-20 mt-1.5" />
                    @endif
                    <x-fields.textarea-field name="og_description" label="OG Description" model="og_description"
                        rows="3" :error="$errors->first('og_description')" />
                </div>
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

                <div class="col-span-1 md:col-span-2">
                    <x-fields.upload-field name="twitter_image" label="Twitter Image (1200x675px recommended)"
                        model="twitter_image" accept="image/*" :error="$errors->first('twitter_image')" />
                </div>

                <div class="col-span-2 space-y-2.5">
                    @if ($blog?->twitter_image)
                        <div class="relative">
                            <img src="{{ Storage::url($blog->twitter_image) }}" alt="Current Twitter Image"
                                loading="lazy" class="w-auto h-20 mt-1.5" />
                        </div>
                    @endif
                    <x-fields.textarea-field name="twitter_description" label="Twitter Description"
                        model="twitter_description" rows="3" :error="$errors->first('twitter_description')" />
                </div>
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Update Blog Post
        </button>
    </form>
</section>
