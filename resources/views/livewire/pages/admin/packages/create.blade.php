<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Models\Package;

new class extends Component {
    public string $name = '';
    public string $slug = '';
    public ?string $description = null;
    public ?string $instructions = null;
    public array $features = [];
    public ?float $passing_score = null;
    public ?int $duration = null;
    public float $price = 0.0;
    public string $billing_interval = 'one_time';
    public int $order = 1;
    public string $status = 'active';
    public ?int $category_id = null;

    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('packages', 'name'),
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('packages', 'slug'),
            ],

            'description' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'features' => ['required', 'array'],

            'passing_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],

            'billing_interval' => [
                'nullable',
                Rule::in(['one_time', 'monthly', 'yearly']),
            ],

            'order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('packages', 'order')
                    ->where(fn ($q) =>
                        $q->where('category_id', $this->category_id)
                    ),
            ],

            'status' => [
                'required',
                Rule::in(['active', 'draft']),
            ],

            'category_id' => ['required', 'exists:categories,id'],
        ];
    }

    public function updatedName(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            if (empty($validated['features'])) {
                $validated['features'] = null;
            }

            Package::create($validated);

            session()->flash('success', 'Package created successfully!');
            return redirect()->route('admin.packages.index');

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix validation errors and try again.',
            ]);
            throw $e;

        } catch (\Throwable $e) {
            \Log::error('Package creation failed', [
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

    <form wire:submit.prevent="save">
        {{-- Basic Package Information --}}
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Package Information</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Package Name" model="name" :required="true"
                    :error="$errors->first('name')" />
                <x-fields.text-field name="slug" label="Slug" model="slug" :error="$errors->first('slug')" />

                <x-fields.select-field name="category_id" label="Category" model="category_id" :options="App\Models\Category::orderBy('order', 'asc')
                    ->get(['id', 'name'])
                    ->map(fn($category) => ['value' => $category->id, 'label' => $category->name])
                    ->toArray()" :required="true" :error="$errors->first('category_id')" />

                <x-fields.numeric-field name="order" label="Order" model="order" min="0"
                    :error="$errors->first('order')" />

                <div class="col-span-1 md:col-span-2">
                    <x-fields.textarea-field name="description" label="Description" model="description" rows="3"
                        :error="$errors->first('description')" />
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-fields.rich-field name="instructions" label="Instructions" model="instructions"
                        :error="$errors->first('instructions')" />
                </div>

                <div class="col-span-1 md:col-span-2">
                    <x-fields.tag-field name="features" label="Features" model="features"
                        placeholder="Add a feature and press Enter" :required="true"
                        :error="$errors->first('features')" />
                </div>

                <x-fields.numeric-field name="passing_score" label="Passing Score (%)" model="passing_score"
                    type="number" step="0.01" placeholder="e.g., 70.00" :error="$errors->first('passing_score')" />
                <x-fields.numeric-field name="duration" label="Duration (minutes)" model="duration" type="number"
                    placeholder="Leave blank for no time limit" :error="$errors->first('duration')" />

                <x-fields.numeric-field name="price" label="Price" model="price" type="number" step="any"
                    :required="true" :error="$errors->first('price')" />
                {{--
                <x-fields.select-field name="billing_interval" label="Billing Interval" model="billing_interval"
                    :options="[
                        ['value' => 'one_time', 'label' => 'One Time'],
                        ['value' => 'monthly', 'label' => 'Monthly'],
                        ['value' => 'yearly', 'label' => 'Yearly'],
                    ]" :required="true" :error="$errors->first('billing_interval')" /> --}}
                <x-fields.select-field name="status" label="Status" model="status"
                    :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]"
                    :required="true" :error="$errors->first('status')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Package
        </button>
    </form>
</section>