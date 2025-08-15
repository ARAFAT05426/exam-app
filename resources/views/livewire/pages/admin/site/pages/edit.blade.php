<?php

use App\Models\Page;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithFileUploads;

    public Page $page;

    // Basic page info
    public string $name = '';
    public string $slug = '';
    public ?string $content = null;

    // SEO: Core
    public ?string $meta_title = null;
    public ?string $meta_description = null;
    public ?string $meta_keywords = null;
    public ?string $canonical_url = null;
    public string $meta_robots = 'index,follow';

    // SEO: Open Graph
    public string $og_type = 'website';
    public ?string $og_title = null;
    public ?string $og_description = null;
    public $og_image = null; // file upload object

    // SEO: Twitter
    public string $twitter_card = 'summary_large_image';
    public ?string $twitter_title = null;
    public ?string $twitter_description = null;
    public $twitter_image = null; // file upload object

    // Scripts / Tracking
    public ?string $head_scripts = null;
    public ?string $body_scripts = null;

    // Guarantee/Warranty Images
    public $guarantee_warranty_images = [];
    public $existing_guarantee_warranty_images = [];

    public function mount(Page $page)
    {
        $this->page = $page;

        // Basic info
        $this->name = $page->name;
        $this->slug = $page->slug;
        $this->content = $page->content;

        // SEO: Core
        $this->meta_title = $page->meta_title;
        $this->meta_description = $page->meta_description;
        $this->meta_keywords = $page->meta_keywords;
        $this->canonical_url = $page->canonical_url;
        $this->meta_robots = $page->meta_robots ?? 'index,follow';

        // SEO: Open Graph
        $this->og_type = $page->og_type ?? 'website';
        $this->og_title = $page->og_title;
        $this->og_description = $page->og_description;
        $this->og_image = null; // for upload only

        // SEO: Twitter
        $this->twitter_card = $page->twitter_card ?? 'summary_large_image';
        $this->twitter_title = $page->twitter_title;
        $this->twitter_description = $page->twitter_description;
        $this->twitter_image = null; // for upload only

        // Scripts
        $this->head_scripts = $page->head_scripts;
        $this->body_scripts = $page->body_scripts;

        // Handle guarantee/warranty images from JSON field
        $this->existing_guarantee_warranty_images = is_array($page->guarantee_warranty_images) ? $page->guarantee_warranty_images : json_decode($page->guarantee_warranty_images ?? '[]', true) ?? [];
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('pages', 'slug')->ignore($this->page->id)],
            'content' => ['nullable', 'string'],

            // SEO: Core
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
            'canonical_url' => ['nullable', 'url'],
            'meta_robots' => ['required', 'string', Rule::in(['index,follow', 'noindex,nofollow', 'index,nofollow', 'noindex,follow'])],

            // SEO: Open Graph
            'og_type' => ['required', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string'],
            'og_image' => ['nullable', 'image', 'max:2048'],

            // SEO: Twitter
            'twitter_card' => ['required', 'string', 'max:255'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string'],
            'twitter_image' => ['nullable', 'image', 'max:2048'],

            // Scripts
            'head_scripts' => ['nullable', 'string'],
            'body_scripts' => ['nullable', 'string'],

            // Guarantee/Warranty Images
            'guarantee_warranty_images.*' => ['nullable', 'image', 'max:2048'],
            'existing_guarantee_warranty_images' => ['nullable', 'array'],
        ];
    }

    public function removeGuaranteeWarrantyImage($index): void
    {
        // Remove from existing images array
        if (isset($this->existing_guarantee_warranty_images[$index])) {
            $imagePath = $this->existing_guarantee_warranty_images[$index];

            // Delete the file from storage
            if (Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            // Remove from array and reindex
            unset($this->existing_guarantee_warranty_images[$index]);
            $this->existing_guarantee_warranty_images = array_values($this->existing_guarantee_warranty_images);
        }
        // Remove from new uploads array
        elseif (isset($this->guarantee_warranty_images[$index])) {
            unset($this->guarantee_warranty_images[$index]);
            $this->guarantee_warranty_images = array_values($this->guarantee_warranty_images);
        }
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Handle guarantee/warranty images
            $allGuaranteeImages = $this->existing_guarantee_warranty_images;

            // Process new uploads
            if (!empty($this->guarantee_warranty_images) && is_array($this->guarantee_warranty_images)) {
                $newGuaranteeImages = collect($this->guarantee_warranty_images)->filter(fn($img) => $img instanceof UploadedFile)->map(fn($img) => $img->store('guarantee_warranty_images', 'public'))->all();

                $allGuaranteeImages = array_merge($allGuaranteeImages, $newGuaranteeImages);
            }

            // Store as JSON in the database (since migration defines it as JSON field)
            $validated['guarantee_warranty_images'] = $allGuaranteeImages;

            // Handle OG image upload
            if ($this->og_image instanceof UploadedFile) {
                // Delete old image if it exists
                if ($this->page->og_image && Storage::disk('public')->exists($this->page->og_image)) {
                    Storage::disk('public')->delete($this->page->og_image);
                }
                // Store new image
                $validated['og_image'] = $this->og_image->store('og_images', 'public');
            } else {
                // Don't overwrite existing image if none is uploaded
                unset($validated['og_image']);
            }

            // Handle Twitter image upload
            if ($this->twitter_image instanceof UploadedFile) {
                // Delete old image if it exists
                if ($this->page->twitter_image && Storage::disk('public')->exists($this->page->twitter_image)) {
                    Storage::disk('public')->delete($this->page->twitter_image);
                }
                // Store new image
                $validated['twitter_image'] = $this->twitter_image->store('twitter_images', 'public');
            } else {
                // Don't overwrite existing image if none is uploaded
                unset($validated['twitter_image']);
            }

            $this->page->update($validated);

            session()->flash('success', 'Page updated successfully!');
            return redirect()->route('site.pages.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            // Clean up newly uploaded images if error occurred after upload
            if (isset($newGuaranteeImages)) {
                foreach ($newGuaranteeImages as $image) {
                    if (Storage::disk('public')->exists($image)) {
                        Storage::disk('public')->delete($image);
                    }
                }
            }

            if (isset($validated['og_image']) && Storage::disk('public')->exists($validated['og_image'])) {
                Storage::disk('public')->delete($validated['og_image']);
            }
            if (isset($validated['twitter_image']) && Storage::disk('public')->exists($validated['twitter_image'])) {
                Storage::disk('public')->delete($validated['twitter_image']);
            }

            \Log::error('Failed to update page', [
                'id' => $this->page->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Failed to update page. Please try again.',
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
        <!-- Basic Page Information -->
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Basic Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Page Name" model="name" :required="true" :error="$errors->first('name')" />
                <x-fields.text-field name="slug" label="Slug" model="slug" :required="true" :error="$errors->first('slug')" />

                <div class="col-span-1 md:col-span-2">
                    <x-fields.rich-field name="content" label="Content" model="content" :value="$content"
                        :error="$errors->first('content')" />
                </div>
            </div>
        </x-common.widget>

        @if ($slug === '/')
            <x-common.widget class="bg-light pb-5 mb-3.5">
                <x-slot name="title">
                    <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Guarantee/Warranty Images</h3>
                </x-slot>

                <div class="px-5 md:px-8 py-3.5">
                    <x-fields.upload-field name="guarantee_warranty_images" label="Upload New Images"
                        model="guarantee_warranty_images" :maxSize="2 * 1024 * 1024" :multiple="true" accept="image/*"
                        :error="$errors->first('guarantee_warranty_images.*')" />

                    @if (count($existing_guarantee_warranty_images) > 0)
                        <div class="mt-3.5">
                            <div class="flex flex-wrap gap-2.5">
                                @foreach ($existing_guarantee_warranty_images as $index => $image)
                                    <div class="mt-1.5 relative group border-0.25">
                                        <img src="{{ Storage::disk('public')->url($image) }}"
                                            class="h-20 w-20 object-cover rounded-xs">
                                        <button type="button"
                                            wire:click="removeGuaranteeWarrantyImage({{ $index }})"
                                            class="absolute -top-1 -right-1 p-1.5 bg-red-500 text-white rounded-sm opacity-0 group-hover:opacity-100 transition-all">
                                            <x-icons.trash class="size-2.5" />
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (is_array($guarantee_warranty_images) && count($guarantee_warranty_images) > 0)
                        <div class="mt-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-2">New Images to Upload:</h4>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach ($guarantee_warranty_images as $index => $image)
                                    @if ($image)
                                        <div class="relative group border border-blue-200 rounded-lg overflow-hidden">
                                            <img src="{{ $image->temporaryUrl() }}" class="h-20 w-20 object-cover"
                                                alt="New Upload Preview">
                                            <button type="button"
                                                wire:click="removeGuaranteeWarrantyImage({{ $index }})"
                                                class="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200 hover:bg-red-600"
                                                title="Remove image">
                                                <x-icons.trash class="size-3" />
                                            </button>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </x-common.widget>
        @endif

        <!-- SEO Core Settings -->
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">SEO Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="meta_title" label="Meta Title" model="meta_title" :error="$errors->first('meta_title')" />
                <x-fields.text-field name="canonical_url" label="Canonical URL" model="canonical_url" type="url"
                    :error="$errors->first('canonical_url')" />

                <x-fields.select-field class="col-span-1 md:col-span-2" name="meta_robots" label="Meta Robots"
                    model="meta_robots" :value="$meta_robots" :options="[
                        ['value' => 'index,follow', 'label' => 'Index, Follow'],
                        ['value' => 'noindex,nofollow', 'label' => 'No Index, No Follow'],
                        ['value' => 'index,nofollow', 'label' => 'Index, No Follow'],
                        ['value' => 'noindex,follow', 'label' => 'No Index, Follow'],
                    ]" :error="$errors->first('meta_robots')" />

                <x-fields.textarea-field class="col-span-1 md:col-span-2" name="meta_description"
                    label="Meta Description" model="meta_description" rows="3" :error="$errors->first('meta_description')" />

                <x-fields.textarea-field class="col-span-1 md:col-span-2" name="meta_keywords" label="Meta Keywords"
                    model="meta_keywords" rows="2" :error="$errors->first('meta_keywords')" />
            </div>
        </x-common.widget>

        <!-- Open Graph Meta -->
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Open Graph Meta</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="og_type" label="OG Type" model="og_type" :value="$og_type"
                    :options="[
                        ['value' => 'website', 'label' => 'Website'],
                        ['value' => 'article', 'label' => 'Article'],
                        ['value' => 'product', 'label' => 'Product'],
                        ['value' => 'profile', 'label' => 'Profile'],
                    ]" :error="$errors->first('og_type')" />

                <x-fields.text-field name="og_title" label="OG Title" model="og_title" :error="$errors->first('og_title')" />

                <div class="col-span-1 md:col-span-2">
                    <x-fields.upload-field name="og_image" label="OG Image" model="og_image" :maxSize="2 * 1024 * 1024"
                        accept="image/*" :required="false" :error="$errors->first('og_image')" />
                </div>

                <div class="col-span-2 space-y-2.5">
                    @if ($page?->og_image)
                        <div class="relative">
                            <img src="{{ Storage::url($page->og_image) }}" alt="Current OG Image" loading="lazy"
                                class="w-full max-h-96 rounded-sm object-cover" />
                        </div>
                    @endif
                    <x-fields.textarea-field name="og_description" label="OG Description" model="og_description"
                        rows="3" :error="$errors->first('og_description')" />
                </div>
            </div>
        </x-common.widget>

        <!-- Twitter Meta -->
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Twitter Meta</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="twitter_card" label="Twitter Card Type" model="twitter_card"
                    :value="$twitter_card" :options="[
                        ['value' => 'summary_large_image', 'label' => 'Summary Large Image'],
                        ['value' => 'summary', 'label' => 'Summary'],
                        ['value' => 'app', 'label' => 'App'],
                        ['value' => 'player', 'label' => 'Player'],
                    ]" :error="$errors->first('twitter_card')" />

                <x-fields.text-field name="twitter_title" label="Twitter Title" model="twitter_title"
                    :error="$errors->first('twitter_title')" />

                <div class="col-span-1 md:col-span-2">
                    <x-fields.upload-field name="twitter_image" label="Twitter Image" model="twitter_image"
                        :maxSize="2 * 1024 * 1024" accept="image/*" :required="false" :error="$errors->first('twitter_image')" />
                </div>

                <div class="col-span-2 space-y-2.5">
                    @if ($page?->twitter_image)
                        <div class="relative">
                            <img src="{{ Storage::url($page->twitter_image) }}" alt="Current Twitter Image"
                                loading="lazy" class="w-full max-h-96 rounded-sm object-cover" />
                        </div>
                    @endif
                    <x-fields.textarea-field name="twitter_description" label="Twitter Description"
                        model="twitter_description" rows="3" :error="$errors->first('twitter_description')" />
                </div>
            </div>
        </x-common.widget>

        <!-- Scripts / Tracking -->
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Custom Scripts</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">

                <x-fields.textarea-field name="head_scripts"
                    label="Head Scripts (These scripts will be inserted before the closing </head> tag.)"
                    model="head_scripts" rows="4" placeholder="Custom scripts before </head>"
                    :error="$errors->first('head_scripts')" />

                <x-fields.textarea-field name="body_scripts"
                    label="Body Scripts (These scripts will be inserted before the closing </body> tag.)"
                    model="body_scripts" rows="4" placeholder="Custom scripts before </body>"
                    :error="$errors->first('body_scripts')" />
            </div>
        </x-common.widget>

        <!-- Submit -->
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Page
        </button>
    </form>
</section>
