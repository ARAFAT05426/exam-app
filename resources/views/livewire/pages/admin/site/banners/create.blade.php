<?php

use App\Models\Banner;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Services\ImageService;
use Illuminate\Support\Facades\Log;

new class extends Component {
    use WithFileUploads;

    public string $type = 'hero';
    public string $heading = '';
    public ?string $sub_heading = null;
    public ?string $description = null;
    public $bg_image;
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
            'status' => ['required', Rule::in(['draft', 'active'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            // ✅ Use ImageService for storing bg_image
            if ($this->bg_image) {
                $validated['bg_image'] = $this->imageService->store($this->bg_image, 'banners');
            }

            // Normalize dates
            $validated['start_date'] = $this->start_date ? \Carbon\Carbon::parse($this->start_date) : null;
            $validated['end_date'] = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : null;

            Banner::create($validated);

            session()->flash('success', 'Banner created successfully!');
            return redirect()->route('site.banners.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            // Clean up uploaded image if something goes wrong
            if (!empty($validated['bg_image'] ?? null)) {
                $this->imageService->delete($validated['bg_image']);
            }

            Log::error('Banner creation failed', [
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
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="save" enctype="multipart/form-data">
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
                ]" value="hero"
                    :required="true" :error="$errors->first('type')" />

                <x-fields.text-field name="heading" label="Heading" model="heading" :error="$errors->first('heading')" />

                <x-fields.text-field class="md:col-span-2" name="sub_heading" label="Sub Heading" model="sub_heading"
                    :error="$errors->first('sub_heading')" />

                <x-fields.upload-field name="bg_image" class="md:col-span-2"
                    label="Background Image (Hero: 1920×1080px • Side: 720×480px • WebP preferred)" model="bg_image"
                    :maxSize="2 * 1024 * 1024" accept="image/*" :error="$errors->first('bg_image')" :required="true" />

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

                <x-fields.select-field name="status" label="Status" model="status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]" value="active"
                    :required="true" :error="$errors->first('status')" />

                <x-fields.date-time-field name="start_date" label="Start Date (optional)" model="start_date"
                    :error="$errors->first('start_date')" />

                <x-fields.date-time-field name="end_date" label="End Date (optional)" model="end_date"
                    :error="$errors->first('end_date')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Banner
        </button>
    </form>
</section>
