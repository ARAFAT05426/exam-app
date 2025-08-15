<?php

use App\Models\Review;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;

new class extends Component {
    public ?int $user_id = null;
    public int $product_id;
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
            'user_id' => ['nullable', 'exists:users,id'],
            'product_id' => ['required', 'exists:products,id'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string'],
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'ip_address' => ['nullable', 'string', 'max:45'],
        ];
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            Review::create($validated);

            session()->flash('success', 'Review created successfully!');
            redirect()->route('admin.reviews.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Review creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong. Try again later.',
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

    <form wire:submit.prevent="save">
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-playfair">Create New Review</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">

                <x-fields.select-field name="user_id" label="User" model="user_id" :options="$users ?? []" :error="$errors->first('user_id')"
                    placeholder="Select user (optional)" />

                <x-fields.select-field name="product_id" label="Product" model="product_id" :options="$products ?? []"
                    :required="true" :error="$errors->first('product_id')" />

                <x-fields.text-field name="first_name" label="First Name" model="first_name" :error="$errors->first('first_name')" />

                <x-fields.text-field name="last_name" label="Last Name" model="last_name" :error="$errors->first('last_name')" />

                <x-fields.text-field name="email" label="Email" model="email" :error="$errors->first('email')" />

                <x-fields.numeric-field name="rating" label="Rating (1-5)" min="1" max="5" model="rating"
                    :required="true" :error="$errors->first('rating')" />

                <x-fields.text-area-field name="comment" label="Comment" model="comment" :required="true"
                    :error="$errors->first('comment')" />

                <x-fields.select-field name="status" label="Status" model="status" :options="[
                    ['value' => 'pending', 'label' => 'Pending'],
                    ['value' => 'approved', 'label' => 'Approved'],
                    ['value' => 'rejected', 'label' => 'Rejected'],
                ]"
                    :required="true" :error="$errors->first('status')" />

                <x-fields.text-field name="ip_address" label="IP Address" model="ip_address" :error="$errors->first('ip_address')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Review
        </button>
    </form>
</section>
