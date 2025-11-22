<?php

use App\Models\Review;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

new class extends Component {
    public Review $review;

    // Review fields based on migration
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public int $rating = 1;
    public string $comment = '';
    public string $status = 'pending';
    public ?string $ip_address = null;

    // Display only
    public string $created_at = '';
    public string $updated_at = '';

    public function mount(Review $review)
    {
        $this->review = $review;

        // Populate fields from existing review
        $this->first_name = $review->first_name ?? '';
        $this->last_name = $review->last_name ?? '';
        $this->email = $review->email ?? '';
        $this->rating = $review->rating ?? 1;
        $this->comment = $review->comment ?? '';
        $this->status = $review->status ?? 'pending';
        $this->ip_address = $review->ip_address;

        // Format timestamps for display
        $this->created_at = $review->created_at?->format('M d, Y h:i A') ?? 'N/A';
        $this->updated_at = $review->updated_at?->format('M d, Y h:i A') ?? 'N/A';
    }

    protected function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string'],
            'status' => ['required', 'string', 'max:50', Rule::in(['pending', 'approved', 'rejected'])],
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // Keep original IP address (don't change it on edit)
            $validated['ip_address'] = $this->review->ip_address;

            $this->review->update($validated);

            session()->flash('success', 'Review updated successfully!');
            return redirect()->route('admin.reviews.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Review update failed', [
                'review_id' => $this->review->id ?? null,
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

    <form wire:submit.prevent="update">
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Edit Review</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                {{-- Reviewer Information --}}
                <x-fields.text-field name="first_name" label="First Name" model="first_name" :required="true"
                    :error="$errors->first('first_name')" />

                <x-fields.text-field name="last_name" label="Last Name" model="last_name" :required="true"
                    :error="$errors->first('last_name')" />

                <x-fields.text-field class="md:col-span-2" name="email" label="Email" type="email" model="email"
                    :error="$errors->first('email')" />

                {{-- Rating --}}
                <x-fields.text-field name="rating" label="Rating (1-5)" type="number" min="1" max="5"
                    model="rating" :required="true" :error="$errors->first('rating')" />

                {{-- Status --}}
                <x-fields.select-field name="status" label="Status" model="status" :value="$status" :options="[
                    ['value' => 'pending', 'label' => 'Pending'],
                    ['value' => 'approved', 'label' => 'Approved'],
                    ['value' => 'rejected', 'label' => 'Rejected'],
                ]"
                    :required="true" :error="$errors->first('status')" />

                {{-- Comment --}}
                <x-fields.textarea-field class="md:col-span-2" name="comment" label="Comment" model="comment"
                    rows="5" :required="true" :error="$errors->first('comment')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Update Review
        </button>
    </form>
</section>
