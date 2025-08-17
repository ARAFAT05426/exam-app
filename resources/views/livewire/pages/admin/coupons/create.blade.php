<?php

use App\Models\Coupon;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;

new class extends Component {
    public string $code = '';
    public string $type = 'fixed';
    public string $value = '';
    public ?string $min_purchase = null;
    public ?int $usage_limit = null;
    public string $status = 'active';
    public ?string $expires_at = null;

    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type' => ['required', Rule::in(['fixed', 'percentage'])],
            'value' => ['required', 'numeric', 'min:0'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'expires_at' => ['nullable', 'date'],
        ];
    }

    public function save()
    {
        try {
            $validated = $this->validate();

            Coupon::create($validated);

            session()->flash('success', 'Coupon created successfully!');
            redirect()->route('admin.coupons.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Coupon creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong. Try again later.',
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
        <x-common.widget class="bg-light pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-Open_Sans">Create New Coupon</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">

                {{-- Code --}}
                <x-fields.text-field name="code" label="Coupon Code" model="code" :required="true"
                    :error="$errors->first('code')" />

                {{-- Type --}}
                <x-fields.select-field name="type" label="Discount Type" model="type" :options="[
                    ['value' => 'fixed', 'label' => 'Fixed'],
                    ['value' => 'percentage', 'label' => 'Percentage'],
                ]"
                    :required="true" :error="$errors->first('type')" />

                {{-- Value --}}
                <x-fields.numeric-field name="value" label="Discount Value" model="value" :required="true"
                    min="0" step="0.01" :error="$errors->first('value')" />

                {{-- Min Purchase --}}
                <x-fields.numeric-field name="min_purchase" label="Minimum Purchase (optional)" model="min_purchase"
                    min="0" step="0.01" :error="$errors->first('min_purchase')" />

                {{-- Usage Limit --}}
                <x-fields.numeric-field name="usage_limit" label="Usage Limit (optional)" model="usage_limit"
                    min="1" :error="$errors->first('usage_limit')" />

                {{-- Expiry --}}
                <x-fields.text-field name="expires_at" label="Expiry Date (YYYY-MM-DD HH:MM)" model="expires_at"
                    :error="$errors->first('expires_at')" />

                {{-- Status --}}
                <x-fields.select-field class="md:col-span-2" name="status" label="Status" model="status"
                    :options="[
                        ['value' => 'active', 'label' => 'Active'],
                        ['value' => 'inactive', 'label' => 'Inactive'],
                    ]" :required="true" :error="$errors->first('status')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Create Coupon
        </button>
    </form>

</section>
