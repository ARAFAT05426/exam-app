<?php

use App\Models\Banner;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

new class extends Component {
    use WithFileUploads;

    public Banner $banner;

    public string $type = 'hero';
    public string $heading = '';
    public ?string $sub_heading = null;
    public ?string $description = null;
    public $bg_image; // temporary uploaded file
    public ?string $existing_bg_image = null;
    public ?string $button_text = null;
    public ?string $link = null;
    public string $status = 'active';
    public int $sort_order = 0;
    public ?string $start_date = null;
    public ?string $end_date = null;

    protected ImageService $imageService;

    public function boot(ImageService $imageService): void
    {
        $this->imageService = $imageService;
    }

    public function mount(Banner $banner): void
    {
        $this->banner = $banner;

        $this->type = $banner->type;
        $this->heading = $banner->heading;
        $this->sub_heading = $banner->sub_heading;
        $this->description = $banner->description;
        $this->button_text = $banner->button_text;
        $this->link = $banner->link;
        $this->status = $banner->status;
        $this->sort_order = $banner->sort_order;
        $this->start_date = $banner->start_date?->toDateString();
        $this->end_date = $banner->end_date?->toDateString();
        $this->existing_bg_image = $banner->bg_image;
    }

    protected function rules(): array
    {
        return [
            'type' => ['required', 'string', 'max:50'],
            'heading' => ['nullable', 'string', 'max:255'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'bg_image' => ['nullable', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584'],
            'button_text' => ['nullable', 'string', 'max:50'],
            'link' => ['required', 'url'],
            'status' => ['required', Rule::in(['draft', 'active', 'archived'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    /**
     * Immediate image update
     */
    public function updatedBgImage(): void
    {
        if ($this->bg_image instanceof UploadedFile) {
            try {
                $this->validate(['bg_image' => ['required', 'mimes:avif,webp,jpeg,png,jpg', 'max:3584']]);

                $path = $this->imageService->update($this->bg_image, $this->banner->bg_image, 'banners');

                $this->banner->update(['bg_image' => $path]);
                $this->existing_bg_image = $path;

                $this->reset(['bg_image']);
            } catch (\Throwable $e) {
                Log::error('Immediate banner image update failed', [
                    'id' => $this->banner->id,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                $this->reset(['bg_image']);
            }
        }
    }

    /**
     * Full banner update with try/catch
     */
    public function update()
    {
        try {
            $validated = $this->validate();

            // Handle image upload
            if ($this->bg_image) {
                $validated['bg_image'] = $this->imageService->update($this->bg_image, $this->banner->bg_image, 'banners');
            } else {
                unset($validated['bg_image']);
            }

            // Normalize dates
            $validated['start_date'] = $this->start_date ? \Carbon\Carbon::parse($this->start_date) : null;
            $validated['end_date'] = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : null;

            $this->banner->update($validated);

            session()->flash('success', 'Banner updated successfully!');
            return redirect()->route('site.banners.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            // Rollback uploaded file if something goes wrong
            if (!empty($validated['bg_image'] ?? null)) {
                $this->imageService->delete($validated['bg_image']);
            }

            Log::error('Banner update failed', [
                'id' => $this->banner->id ?? null,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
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
        {{-- Banner Type and Basic Info --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Banner Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="type" label="Banner Type" model="type" :options="[
                    ['value' => 'main_banner', 'label' => 'Main Banner'], // Main homepage banner
                    ['value' => 'side_banner_1', 'label' => 'Side Banner 1'], // Side banner homepage banner 1
                    ['value' => 'side_banner_2', 'label' => 'Side Banner 2'], // Side banner homepage banner 2
                    ['value' => 'promotion', 'label' => 'Promotion / Offer'], // Discounts, limited-time deals
                    ['value' => 'announcement', 'label' => 'Announcement'], // Updates, important notices
                    ['value' => 'event', 'label' => 'Event Banner'], // Webinars, launches, occasions
                    ['value' => 'collection', 'label' => 'Collection Showcase'], // Product categories or themes
                ]"
                    :value="$type" :required="true" :error="$errors->first('type')" />

                <x-fields.text-field name="heading" label="Heading" model="heading" :error="$errors->first('heading')" />

                <x-fields.text-field class="md:col-span-2" name="sub_heading" label="Sub Heading" model="sub_heading"
                    :error="$errors->first('sub_heading')" />

                <div class="col-span-1 md:col-span-2 space-y-2.5">
                    <x-fields.upload-field name="bg_image"
                        label="Background Image (Hero: 1920×1080px • Side: 720×480px • WebP preferred)" model="bg_image"
                        :maxSize="2 * 1024 * 1024" accept="image/*" :required="false" :error="$errors->first('bg_image')" />

                    @if ($banner?->bg_image)
                        <img src="{{ Storage::url($banner->bg_image) }}" alt="Current Banner Image" loading="lazy"
                            class="w-full max-h-96 rounded-sm" />
                    @endif
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-fields.textarea-field name="description" label="Description" model="description" rows="4"
                        :error="$errors->first('description')" />
                </div>
            </div>
        </x-common.widget>

        {{-- Button & Link --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Button & Link</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="button_text" label="Button Text" model="button_text" maxlength="50"
                    :error="$errors->first('button_text')" />

                <x-fields.text-field name="link" label="Button Link" type="url" model="link"
                    placeholder="https://example.com" :error="$errors->first('link')" :required="true" />
            </div>
        </x-common.widget>

        {{-- Scheduling & Order --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Scheduling & Order</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="sort_order" label="Sort Order" type="number" model="sort_order"
                    min="0" max="255" :required="true" :error="$errors->first('sort_order')" />

                <x-fields.select-field name="status" label="Status" model="status" :value="$status"
                    :options="[
                        ['value' => 'active', 'label' => 'Active'],
                        ['value' => 'draft', 'label' => 'Draft'],
                        ['value' => 'archived', 'label' => 'Archived'],
                    ]" :required="true" :error="$errors->first('status')" />

                <x-fields.date-time-field name="start_date" label="Start Date (optional)" model="start_date"
                    :error="$errors->first('start_date')" />

                <x-fields.date-time-field name="end_date" label="End Date (optional)" model="end_date"
                    :error="$errors->first('end_date')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Banner
        </button>
    </form>
</section>
