<?php

use App\Models\Review;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

new class extends Component {
    // Review fields based on migration
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public int $rating = 0;
    public string $comment = '';
    public string $status = 'pending';
    public ?string $ip_address = null;

    protected function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string'],
            'status' => ['required', 'string', 'max:50', Rule::in(['pending', 'approved', 'rejected'])],
            'ip_address' => ['nullable', 'string', 'max:45'],
        ];
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            // Automatically capture IP address
            $validated['ip_address'] = request()->ip();

            Review::create($validated);

            session()->flash('success', 'Review created successfully!');
            return redirect()->route('admin.reviews.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Review creation failed', [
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

    <form wire:submit.prevent="save">
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Create New Review</h3>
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
                <x-fields.select-field name="status" label="Status" model="status" :options="[
                    ['value' => 'pending', 'label' => 'Pending'],
                    ['value' => 'approved', 'label' => 'Approved'],
                    ['value' => 'rejected', 'label' => 'Rejected'],
                ]" :required="true"
                    :error="$errors->first('status')" />

                {{-- Comment --}}
                <x-fields.textarea-field class="md:col-span-2" name="comment" label="Comment" model="comment"
                    rows="5" :required="true" :error="$errors->first('comment')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5 md:py-3.5">
            Create Review
        </button>
    </form>
</section>
