<?php

namespace App\Livewire\Pages\Guest\Checkout;

use Livewire\Component;
use App\Models\Coupon;

class Summary extends Component
{
    public array $items = [];
    public array $orderSummary = [];
    public string $coupon_code = '';
    public bool $couponApplied = false;

    public function mount($items = [], $orderSummary = [])
    {
        $this->items = $items;
        $this->orderSummary = $orderSummary;
        $this->couponApplied = !empty($orderSummary['discount'] ?? 0);
        $this->coupon_code = $orderSummary['coupon_code'] ?? '';
    }

    protected $listeners = ['update-summary' => 'updateSummary'];

    public function updateSummary($items, $orderSummary)
    {
        $this->items = $items;
        $this->orderSummary = $orderSummary;
        $this->couponApplied = !empty($orderSummary['discount'] ?? 0);
        $this->coupon_code = $orderSummary['coupon_code'] ?? '';
    }

    public function applyCoupon()
    {
        $code = strtoupper(trim($this->coupon_code));

        if (!$code) return $this->alert('warning', 'Please enter a coupon code.');
        if ($this->couponApplied) return $this->alert('warning', 'A coupon has already been applied.');

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isActive()) {
            $message = $coupon
                ? ($coupon->isExpired() ? 'This coupon has expired.' : 'This coupon is not active or usage limit reached.')
                : 'Invalid coupon code.';
            return $this->alert('error', $message);
        }

        $subtotal = $this->orderSummary['subtotal'] ?? 0;

        if (($coupon->min_purchase ?? 0) > $subtotal) {
            return $this->alert('warning', "Minimum order amount of \${$coupon->min_purchase} required for this coupon.");
        }

        $discount = $this->calculateDiscount($coupon, $subtotal);

        $this->orderSummary['discount'] = $discount;
        $this->orderSummary['coupon_code'] = $code;
        $this->couponApplied = true;

        $this->recalculateTotal();
        $this->alert('success', "Coupon {$code} applied! You saved \${$discount}.");
        $this->dispatch('coupon-applied', $this->orderSummary, $code);
    }

    public function removeCoupon()
    {
        $this->orderSummary['discount'] = 0;
        $this->orderSummary['coupon_code'] = '';
        $this->coupon_code = '';
        $this->couponApplied = false;

        $this->recalculateTotal();
        $this->alert('success', 'Coupon removed.');
        $this->dispatch('coupon-removed', $this->orderSummary);
    }

    public function checkout()
    {
        if (empty($this->items)) return $this->alert('error', 'Your cart is empty.');
        $this->dispatch('checkout');
    }

    private function calculateDiscount(Coupon $coupon, float $subtotal): float
    {
        return match ($coupon->type) {
            'fixed' => min($coupon->value, $subtotal),
            'percentage' => round(min(($subtotal * $coupon->value) / 100, $coupon->max_discount_amount ?? PHP_INT_MAX), 2),
            default => 0
        };
    }

    private function recalculateTotal()
    {
        $this->orderSummary['total'] = max(0, ($this->orderSummary['subtotal'] ?? 0) - ($this->orderSummary['discount'] ?? 0));
    }

    private function alert($type, $message)
    {
        $this->dispatch('alert', compact('type', 'message'));
    }

    protected function rules()
    {
        return ['coupon_code' => 'nullable|string|max:50'];
    }

    public function render()
    {
        return view('livewire.pages.guest.checkout.summary');
    }
}
