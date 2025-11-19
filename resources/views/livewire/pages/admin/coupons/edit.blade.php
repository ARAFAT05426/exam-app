<?php

use App\Models\Coupon;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;

new class extends Component {
    public Coupon $coupon;

    public string $code = '';
    public string $type = 'fixed';
    public float $value = 0;
    public ?float $min_purchase = null;
    public ?int $usage_limit = null;
    public string $status = 'active';
    public ?string $expires_at = null;

    public function mount(Coupon $coupon)
    {
        $this->coupon = $coupon;

        $this->code = $coupon->code;
        $this->type = $coupon->type;
        $this->value = $coupon->value;
        $this->min_purchase = $coupon->min_purchase;
        $this->usage_limit = $coupon->usage_limit;
        $this->status = $coupon->status;
        $this->expires_at = optional($coupon->expires_at)->toDateString();
    }

    protected function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($this->coupon->id)],
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'value' => ['required', 'numeric', 'min:0'],
            'min_purchase' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'expires_at' => ['nullable', 'date', 'after:today'],
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            if ($validated['expires_at']) {
                $validated['expires_at'] = \Carbon\Carbon::parse($validated['expires_at']);
            } else {
                $validated['expires_at'] = null;
            }

            $this->coupon->update($validated);

            session()->flash('success', 'Coupon updated successfully!');

            redirect()->route('admin.coupons.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Coupon update failed', [
                'id' => $this->coupon->id ?? null,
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
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Edit Coupon</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">

                <x-fields.text-field name="code" label="Coupon Code" model="code" maxlength="50" :required="true"
                    :error="$errors->first('code')" />

                <x-fields.select-field name="type" label="Type" model="type" :options="[
                    ['value' => 'fixed', 'label' => 'Fixed Amount'],
                    ['value' => 'percentage', 'label' => 'Percentage'],
                ]" :value="$type"
                    :required="true" :error="$errors->first('type')" />

                <x-fields.numeric-field name="value" label="Value" step="0.01" min="0" model="value"
                    :required="true" :error="$errors->first('value')" />

                <x-fields.numeric-field name="min_purchase" label="Minimum Purchase Amount" step="0.01"
                    min="0" model="min_purchase" :required="false" :error="$errors->first('min_purchase')" />

                <x-fields.numeric-field name="usage_limit" label="Usage Limit" type="number" min="1"
                    model="usage_limit" :required="false" :error="$errors->first('usage_limit')" />

                <x-fields.select-field name="status" label="Status" model="status" :options="[['value' => 'active', 'label' => 'Active'], ['value' => 'inactive', 'label' => 'Inactive']]"
                    :value="$status" :required="true" :error="$errors->first('status')" />

                <x-fields.date-time-field class="col-span-1 md:col-span-2" name="expires_at" label="Expiration Date"
                    model="expires_at" :error="$errors->first('expires_at')" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Coupon
        </button>
    </form>
</section>
