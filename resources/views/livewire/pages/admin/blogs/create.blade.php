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

    // Basic blog info
    public string $title = '';
    public string $slug = '';
    public string $excerpt = '';
    public string $content = '';
    public string $status = 'active';
    public int $read_time = 0;

    // Media
    public $featured_image = null;
    public $gallery = []; // For the Livewire wire:model input
    public array $uploaded_gallery_paths = []; // To hold the paths of successfully uploaded images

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
    public $og_image = null;

    // Twitter Card Info
    public string $twitter_card = 'summary_large_image';
    public string $twitter_title = '';
    public string $twitter_description = '';
    public $twitter_image = null;

    protected ImageService $imageService;

    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blogs')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', 'max:20', Rule::in(['active', 'draft'])],
            'read_time' => ['required', 'integer', 'min:0'],

            // Media
            'featured_image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3584'],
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

    public function updatedTitle($value): void
    {
        $this->slug = Str::slug($value);
    }

    /**
     * Instantly handle gallery image uploads.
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
                    // Merge with already uploaded images
                    $this->uploaded_gallery_paths = array_merge($this->uploaded_gallery_paths, $newPaths);
                }

                // Reset the wire:model to allow re-uploading the same files if needed
                $this->reset(['gallery']);
            } catch (\Throwable $e) {
                Log::error('Instant gallery image upload failed', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $this->reset(['gallery']);
                $this->dispatch('alert', [
                    'type' => 'error',
                    'message' => 'One or more images failed to upload. Please check the file type and size.',
                ]);
            }
        }
    }

    /**
     * Remove an image from the gallery preview and delete it from storage.
     */
    public function removeGalleryImage($index): void
    {
        try {
            if (isset($this->uploaded_gallery_paths[$index])) {
                $imagePath = $this->uploaded_gallery_paths[$index];
                $this->imageService->delete($imagePath);

                // Remove from array and re-index
                unset($this->uploaded_gallery_paths[$index]);
                $this->uploaded_gallery_paths = array_values($this->uploaded_gallery_paths);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to remove gallery image', [
                'index' => $index,
                'message' => $e->getMessage(),
            ]);
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Could not remove the image. Please try again.',
            ]);
        }
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            // Handle single image uploads
            if ($this->featured_image) {
                $validated['featured_image'] = $this->imageService->store($this->featured_image, 'blogs');
            }
            if ($this->og_image) {
                $validated['og_image'] = $this->imageService->store($this->og_image, 'blogs/og');
            }
            if ($this->twitter_image) {
                $validated['twitter_image'] = $this->imageService->store($this->twitter_image, 'blogs/twitter');
            }

            // Add the gallery paths to the validated data
            $validated['gallery'] = !empty($this->uploaded_gallery_paths) ? $this->uploaded_gallery_paths : null;

            // Create record
            Blog::create($validated);

            session()->flash('success', 'Blog post created successfully!');
            return redirect()->route('admin.blogs.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            // Cleanup uploaded images on error
            if (isset($validated['featured_image'])) {
                $this->imageService->delete($validated['featured_image']);
            }
            if (isset($validated['og_image'])) {
                $this->imageService->delete($validated['og_image']);
            }
            if (isset($validated['twitter_image'])) {
                $this->imageService->delete($validated['twitter_image']);
            }
            foreach ($this->uploaded_gallery_paths as $path) {
                $this->imageService->delete($path);
            }

            Log::error('Blog creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong. Please try again later.',
            ]);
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

    <form wire:submit.prevent="save" enctype="multipart/form-data">

        {{-- Blog Information --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Blog Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field class="md:col-span-2" name="title" label="Blog Title" model="title"
                    :error="$errors->first('title')" :required="true" />
                <x-fields.text-field class="md:col-span-2" name="slug" label="Slug" model="slug"
                    :error="$errors->first('slug')" :required="true" />

                <x-fields.textarea-field class="md:col-span-2" name="excerpt" label="Excerpt" model="excerpt"
                    rows="3" placeholder="A brief summary of the blog post." :error="$errors->first('excerpt')" />

                <x-fields.upload-field name="featured_image" label="Featured Image (1200x630px recommended)"
                    model="featured_image" accept="image/*" :required="true" :error="$errors->first('featured_image')" />

                <x-fields.select-field name="status" label="Status" model="status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" :required="true"
                    :error="$errors->first('status')" />

                <x-fields.numeric-field class="md:col-span-2" name="read_time" label="Read Time (minutes)"
                    type="number" model="read_time" min="0" :required="true" :error="$errors->first('read_time')" />

            </div>
        </x-common.widget>

        {{-- Gallery --}}
        {{-- <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-open_Sans">Gallery</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5">
                <x-fields.upload-field name="gallery" label="Upload Gallery Images" model="gallery" :multiple="true"
                    accept="image/*" :error="$errors->first('gallery.*')" />

                @if (count($uploaded_gallery_paths) > 0)
                    <div class="mt-3.5">
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($uploaded_gallery_paths as $index => $imagePath)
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
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Content</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5">
                <x-fields.rich-field name="content" label="Blog Content" model="content" rows="10"
                    :required="true" :error="$errors->first('content')" />
            </div>
        </x-common.widget>

        {{-- SEO & Content --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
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
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Open Graph (Social Media)</h3>
            </x-slot>
            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="og_type" label="OG Type" model="og_type" :options="[['value' => 'website', 'label' => 'Website'], ['value' => 'article', 'label' => 'Article']]"
                    :error="$errors->first('og_type')" />

                <x-fields.text-field name="og_title" label="OG Title" model="og_title" :error="$errors->first('og_title')" />

                <x-fields.upload-field class="col-span-1 md:col-span-2" name="og_image"
                    label="OG Image (1200x630px recommended)" model="og_image" accept="image/*" :error="$errors->first('og_image')" />

                <x-fields.textarea-field class="col-span-1 md:col-span-2" name="og_description" label="OG Description"
                    model="og_description" rows="3" :error="$errors->first('og_description')" />
            </div>
        </x-common.widget>

        {{-- Twitter Card --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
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

                <x-fields.upload-field class="col-span-1 md:col-span-2" name="twitter_image"
                    label="Twitter Image (1200x675px recommended)" model="twitter_image" accept="image/*"
                    :error="$errors->first('twitter_image')" />

                <x-fields.textarea-field class="col-span-1 md:col-span-2" name="twitter_description"
                    label="Twitter Description" model="twitter_description" rows="3" :error="$errors->first('twitter_description')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Create Blog Post
        </button>
    </form>
</section>
