<?php

use App\Models\HeroSlide;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use Illuminate\Http\UploadedFile;

new class extends Component {
    use WithFileUploads;

    public HeroSlide $slide;

    public string $heading = '';
    public $bg_image = null; // nullable for file upload
    public ?string $sub_heading = null;
    public ?string $description = null;
    public ?string $button_text = null;
    public ?string $link = null;
    public string $status = 'active';
    public int $sort_order = 0;

    public function mount(HeroSlide $slide)
    {
        $this->slide = $slide;

        $this->heading = $slide->heading;
        $this->sub_heading = $slide->sub_heading;
        $this->description = $slide->description;
        $this->button_text = $slide->button_text;
        $this->link = $slide->link;
        $this->status = $slide->status;
        $this->sort_order = $slide->sort_order;

        // Don't set $bg_image here because it's for file uploads
        $this->bg_image = null;
    }

    protected function rules(): array
    {
        return [
            'heading' => ['nullable', 'string', 'max:255'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:50'],
            'link' => ['nullable', 'url'],
            'status' => ['required', Rule::in(['active', 'inactive', 'draft'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
            'bg_image' => ['nullable', 'image', 'max:2048'], // max 2MB
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Handle image upload if new file is selected
            if ($this->bg_image instanceof UploadedFile) {
                if ($this->slide->bg_image && Storage::disk('public')->exists($this->slide->bg_image)) {
                    Storage::disk('public')->delete($this->slide->bg_image);
                }

                $validated['bg_image'] = $this->bg_image->store('hero_slides', 'public');
            } else {
                unset($validated['bg_image']); // Do not overwrite with null
            }

            $this->slide->update($validated);

            $this->dispatch('alert', [
                'type' => 'success',
                'message' => 'Slide updated successfully!',
            ]);

            return redirect()->route('site.hero-slides.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e; // Let Livewire highlight fields
        } catch (\Throwable $e) {
            if (!empty($validated['bg_image'])) {
                Storage::disk('public')->delete($validated['bg_image']);
            }

            \Log::error('Hero slide update failed', [
                'id' => $this->slide->id ?? null,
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

    <form wire:submit.prevent="update" enctype="multipart/form-data">
        {{-- Slide Content --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Slide Content</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.text-field name="heading" label="Heading" model="heading" :error="$errors->first('heading')" />

                <x-fields.text-field name="sub_heading" label="Sub Heading" model="sub_heading" :error="$errors->first('sub_heading')" />

                <div class="col-span-2">
                    <x-fields.textarea-field name="description" label="Description" model="description" rows="4"
                        :error="$errors->first('description')" />
                </div>

                <div class="col-span-2 space-y-2.5">
                    <x-fields.upload-field name="bg_image" label="Background Image (optional)" model="bg_image"
                        :maxSize="2 * 1024 * 1024" accept="image/*" :required="false" :error="$errors->first('bg_image')" />

                    @if ($slide?->bg_image)
                        <img src="{{ Storage::url($slide->bg_image) }}" alt="Current Slide Image" loading="lazy"
                            class="w-full max-h-96 rounded-sm" />
                    @endif

                </div>
            </div>
        </x-common.widget>

        {{-- Button & Settings --}}
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Button & Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-2 gap-3.5">
                <x-fields.text-field name="button_text" label="Button Text" model="button_text" maxlength="50"
                    :error="$errors->first('button_text')" />

                <x-fields.select-field name="status" label="Status" model="status" :value="$status" :options="[
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'inactive', 'label' => 'Inactive'],
                    ['value' => 'draft', 'label' => 'Draft'],
                ]"
                    :required="true" :error="$errors->first('status')" />

                <x-fields.text-field name="link" label="Button Link" type="url" model="link"
                    placeholder="https://example.com" :error="$errors->first('link')" />

                <x-fields.text-field name="sort_order" label="Sort Order" type="number" model="sort_order"
                    min="0" :required="true" :error="$errors->first('sort_order')" />
            </div>
        </x-common.widget>

        {{-- Submit --}}
        <button type="submit" class="mt-3.5 w-full btn-primary px-5 py-3.5">
            Update Slide
        </button>
    </form>

</section>
