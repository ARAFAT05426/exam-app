<?php

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;

new class extends Component {
    public Review $review;

    public ?int $user_id = null;
    public ?int $product_id = null;
    public int $rating = 1;
    public string $comment = '';
    public string $status = 'pending'; // pending, approved, rejected

    // Guest user fields
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';

    public function mount(Review $review)
    {
        $this->review = $review;

        $this->user_id = $review->user_id;
        $this->product_id = $review->product_id;
        $this->rating = $review->rating;
        $this->comment = $review->comment;
        $this->status = $review->status;

        // Fill guest info if user_id is null
        if (!$this->user_id) {
            $this->first_name = $review->first_name ?? '';
            $this->last_name = $review->last_name ?? '';
            $this->email = $review->email ?? '';
        }
    }

    protected function rules(): array
    {
        $rules = [
            'user_id' => ['nullable', 'exists:users,id'],
            'product_id' => ['required', 'exists:products,id', Rule::unique('reviews', 'product_id')->where(fn($query) => $query->where('user_id', $this->user_id))->ignore($this->review->id)],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ];

        if (!$this->user_id) {
            // Add validation for guest fields
            $rules['first_name'] = ['required', 'string', 'max:255'];
            $rules['last_name'] = ['required', 'string', 'max:255'];
            $rules['email'] = ['required', 'email', 'max:255'];
        }

        return $rules;
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            // If user_id is null, save guest info
            if (!$this->user_id) {
                $validated['first_name'] = $this->first_name;
                $validated['last_name'] = $this->last_name;
                $validated['email'] = $this->email;
            }

            $this->review->update($validated);

            session()->flash('success', 'Review updated successfully!');

            redirect()->route('admin.reviews.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Review update failed', [
                'id' => $this->review->id ?? null,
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

<form wire:submit.prevent="update">
    <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
        <x-slot name="title">
            <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Edit Review</h3>
        </x-slot>

        <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
            <x-fields.select-field name="user_id" label="User (leave empty for guest)" model="user_id" :options="\App\Models\User::all()->map(fn($u) => ['value' => $u->id, 'label' => $u->name])->toArray()"
                :error="$errors->first('user_id')" />

            @if (!$user_id)
                <x-fields.text-field name="first_name" label="First Name" model="first_name" :required="true"
                    :error="$errors->first('first_name')" />
                <x-fields.text-field name="last_name" label="Last Name" model="last_name" :required="true"
                    :error="$errors->first('last_name')" />
                <x-fields.text-field name="email" label="Email" model="email" :required="true" :error="$errors->first('email')" />
            @endif

            <x-fields.select-field name="product_id" label="Product" model="product_id" :options="\App\Models\Product::all()->map(fn($p) => ['value' => $p->id, 'label' => $p->name])->toArray()"
                :required="true" :error="$errors->first('product_id')" />

            <x-fields.numeric-field name="rating" label="Rating (1-5)" min="1" max="5" model="rating"
                :required="true" :error="$errors->first('rating')" />

            <x-fields.select-field name="status" label="Status" model="status" :options="[
                ['value' => 'pending', 'label' => 'Pending'],
                ['value' => 'approved', 'label' => 'Approved'],
                ['value' => 'rejected', 'label' => 'Rejected'],
            ]" :required="true"
                :error="$errors->first('status')" />

            <x-fields.textarea-field class="md:col-span-2" name="comment" label="Comment" model="comment"
                :required="true" :error="$errors->first('comment')" />
        </div>
    </x-common.widget>

    <button type="submit" class="w-full btn-primary px-5 py-2.5">
        Update Review
    </button>
</form>
