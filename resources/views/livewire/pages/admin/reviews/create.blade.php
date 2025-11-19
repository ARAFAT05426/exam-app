<?php

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;

new class extends Component {
    public string $user_id = ''; // Changed from ?string to string and initialized as empty string
    public int $product_id;
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public int $rating = 0;
    public string $comment = '';
    public string $status = 'pending';
    public ?string $ip_address = null;

    public array $users = [];
    public array $products = [];

    public function mount()
    {
        // Correct way to combine the guest option with user list
        $this->users = array_merge([['value' => 'guest', 'label' => 'Guest User']], User::all()->map(fn($user) => ['value' => (string) $user->id, 'label' => $user->name])->toArray());

        $this->products = Product::all()->map(fn($product) => ['value' => (string) $product->id, 'label' => $product->name])->toArray();
    }

    protected function rules(): array
    {
        $rules = [
            'user_id' => ['required'],
            'product_id' => ['required', 'exists:products,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string'],
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'ip_address' => ['nullable', 'string', 'max:45'],
        ];

        if ($this->user_id === 'guest') {
            $rules['first_name'] = ['required', 'string', 'max:100'];
            $rules['last_name'] = ['required', 'string', 'max:100'];
            $rules['email'] = ['required', 'email', 'max:150'];
        } else {
            $rules['user_id'][] = 'exists:users,id';
        }

        return $rules;
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            if ($this->user_id === 'guest') {
                $validated['user_id'] = null;
            }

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

<form wire:submit.prevent="save">
    <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
        <x-slot name="title">
            <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Create New Review</h3>
        </x-slot>

        <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">

            {{-- User select --}}
            <x-fields.select-field name="user_id" label="User" model="user_id" :options="$users"
                placeholder="Select user (optional)" :error="$errors->first('user_id')" />

            {{-- Guest fields shown dynamically --}}
            @if ($user_id === 'guest' || $user_id === '')
                <x-fields.text-field name="first_name" label="First Name" model="first_name" :required="true"
                    :error="$errors->first('first_name')" />
                <x-fields.text-field name="last_name" label="Last Name" model="last_name" :required="true"
                    :error="$errors->first('last_name')" />
                <x-fields.text-field name="email" label="Email" model="email" :required="true" :error="$errors->first('email')" />
            @endif

            {{-- Product select --}}
            <x-fields.select-field name="product_id" label="Product" model="product_id" :options="$products"
                :required="true" :error="$errors->first('product_id')" />

            {{-- Rating --}}
            <x-fields.numeric-field name="rating" label="Rating (1-5)" min="1" max="5" model="rating"
                :required="true" :error="$errors->first('rating')" />

            {{-- Status --}}
            <x-fields.select-field class="md:col-span-2" name="status" label="Status" model="status" :options="[
                ['value' => 'pending', 'label' => 'Pending'],
                ['value' => 'approved', 'label' => 'Approved'],
                ['value' => 'rejected', 'label' => 'Rejected'],
            ]"
                :required="true" :error="$errors->first('status')" />

            {{-- Comment --}}
            <x-fields.textarea-field class="md:col-span-2" name="comment" label="Comment" model="comment"
                :required="true" :error="$errors->first('comment')" />
        </div>
    </x-common.widget>

    <button type="submit" class="w-full btn-primary px-5 py-2.5">
        Create Review
    </button>
</form>
