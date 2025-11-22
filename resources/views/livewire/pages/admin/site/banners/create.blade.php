<?php

use App\Models\Banner;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

new class extends Component {
    // Banner Content
    public string $bg_image = '';
    public ?string $content = null;

    // Button & Link
    public ?string $button_text = null;
    public ?string $link = null;

    // Publishing Options
    public string $status = 'active';
    public int $sort_order = 0;
    public ?string $start_date = null;
    public ?string $end_date = null;

    protected function rules(): array
    {
        return [
            'bg_image' => ['required', 'string'],
            'content' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:50'],
            'link' => ['nullable', 'url'],
            'status' => ['required', Rule::in(['active', 'draft'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            // Normalize dates
            $validated['start_date'] = $this->start_date ? \Carbon\Carbon::parse($this->start_date) : null;
            $validated['end_date'] = $this->end_date ? \Carbon\Carbon::parse($this->end_date) : null;

            // Create banner
            Banner::create($validated);

            session()->flash('success', 'Banner created successfully!');
            return redirect()->route('site.banners.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Banner creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $this->all(),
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

    <form wire:submit.prevent="save">
        {{-- Banner Type and Image --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4">Banner Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="type" label="Banner Type" model="type" :options="[['value' => 'hero', 'label' => 'Hero'], ['value' => 'side', 'label' => 'Side']]"
                    :required="true" :error="$errors->first('type')" />

                {{-- Media Picker Component for Background Image --}}
                <x-fields.media-picker class="col-span-1 md:col-span-2" name="bg_image"
                    label="Background Image (Hero: 1920×1080px • WebP preferred)" model="bg_image" accept="image/*"
                    :error="$errors->first('bg_image')" :required="true" />
            </div>
        </x-common.widget>

        {{-- Banner Content --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4">Banner Content</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5">
                <x-fields.rich-field name="content" label="Banner Content" model="content"
                    placeholder="Enter banner content with headings, text, etc." :error="$errors->first('content')" />
            </div>
        </x-common.widget>

        {{-- Button & Link --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4">Button & Link</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="button_text" label="Button Text" model="button_text" maxlength="50"
                    placeholder="e.g., Learn More" :error="$errors->first('button_text')" />

                <x-fields.text-field name="link" label="Button Link" type="url" model="link"
                    placeholder="https://example.com" :error="$errors->first('link')" />
            </div>
        </x-common.widget>

        {{-- Publishing Options --}}
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4">Publishing Options</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="sort_order" label="Sort Order" type="number" model="sort_order"
                    min="0" max="255" :required="true" :error="$errors->first('sort_order')" />

                <x-fields.select-field name="status" label="Status" model="status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]"
                    :required="true" :error="$errors->first('status')" />

                <x-fields.date-time-field name="start_date" label="Start Date (optional)" model="start_date"
                    :error="$errors->first('start_date')" />

                <x-fields.date-time-field name="end_date" label="End Date (optional)" model="end_date"
                    :error="$errors->first('end_date')" />
            </div>
        </x-common.widget>

        {{-- Submit Button --}}
        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Create Banner
        </button>
    </form>
</section>
