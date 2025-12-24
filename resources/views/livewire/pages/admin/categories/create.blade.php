<?php

use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Models\Category;

new class extends Component {
    public string $name = '';
    public string $slug = '';
    public string $description = '';
    public int $order = 1;
    public string $status = 'active';

    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name'),
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('categories', 'slug'),
            ],

            'description' => ['nullable', 'string'],

            'order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('categories', 'order'),
            ],

            'status' => [
                'required',
                Rule::in(['active', 'draft']),
            ],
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

            Category::create($validated);

            cache()->forget('nav_categories');

            session()->flash('success', 'Category created successfully!');
            return redirect()->route('admin.categories.index');

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;

        } catch (\Throwable $e) {
            \Log::error('Category creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong while creating the Category. Please try again.',
            ]);
        }
    }
}; ?>


<section>
    @foreach (['success', 'error'] as $msg)
    @if (session()->has($msg))
    <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
    @endif
    @endforeach

    <form wire:submit.prevent="save">
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Create New Category</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">

                <x-fields.text-field name="name" label="Name" model="name" :required="true"
                    :error="$errors->first('name')" />

                <x-fields.text-field name="slug" label="Slug" model="slug" :error="$errors->first('slug')" />

                <x-fields.numeric-field name="order" label="Order" model="order" min="1"
                    :error="$errors->first('order')" />

                <x-fields.select-field name="status" label="Status" model="status"
                    :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'draft', 'label' => 'Draft']]"
                    :required="true" :error="$errors->first('status')" />
            </div>

            <div class="px-5 md:px-8 py-3.5">
                <x-fields.textarea-field name="description" label="Description" model="description"
                    :error="$errors->first('description')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Category
        </button>
    </form>
</section>