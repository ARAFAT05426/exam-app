<?php

namespace App\Livewire\Pages\Guest\Checkout;

use Livewire\Component;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;

class Index extends Component
{
    public array $items = [];
    public array $orderSummary = [
        'subtotal' => 0,
        'discount' => 0,
        'shipping_cost' => 0,
        'tax' => 0,
        'total' => 0,
    ];

    public string $customer_name = '';
    public string $customer_email = '';
    public string $customer_phone = '+880';

    public string $shipping_country = 'Bangladesh';
    public string $shipping_city = '';
    public string $shipping_state = '';
    public string $shipping_postcode = '';
    public string $shipping_address = '';

    public string $payment_method = 'stripe';
    public string $coupon_code = '';
    public string $notes = '';

    public function mount(CartService $cartService): void
    {
        $this->items = $cartService->toArray();
        $this->calculateSummary();
        $this->populateUser();
    }

    protected function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'nullable|string|max:100',
            'shipping_postcode' => 'nullable|string|max:20',
            'shipping_address' => 'required|string|max:255',
            'payment_method' => ['required', Rule::in(['stripe', 'paypal', 'sslcommerz', 'cod'])],
        ];
    }

    #[On('checkout')]
    public function checkout(OrderService $orderService, CartService $cartService): void
    {
        try {
            $this->validate();

            $orderData = $this->orderData();

            $order = $orderService->create($orderData, $this->items);
            $cartService->clear();

            $this->redirect(route('checkout.success', ['order' => $order->id]));
            session()->flash('checkout_message', 'Order placed successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;  // re-throw to let Livewire handle showing errors on fields
        } catch (\Throwable $e) {
            \Log::error('Order creation failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->redirect(route('checkout.failed', ['order' => $order->id]));
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Failed to place order. Please try again later.',
            ]);
        }
    }


    #[On('coupon-applied')]
    public function handleCouponApplied(array $orderSummary, string $couponCode): void
    {
        $this->orderSummary = $orderSummary;
        $this->coupon_code = $couponCode;
    }

    #[On('coupon-removed')]
    public function handleCouponRemoved(array $orderSummary): void
    {
        $this->orderSummary = $orderSummary;
        $this->coupon_code = '';
    }

    private function calculateSummary(): void
    {
        $subtotal = collect($this->items)->sum(fn($item) => $item['price'] * $item['quantity']);

        $this->orderSummary = [
            'subtotal' => $subtotal,
            'discount' => $this->calculateDiscount($subtotal),
            'shipping_cost' => $this->calculateShipping($subtotal),
            'tax' => $this->calculateTax($subtotal),
            'total' => 0,
        ];

        $this->orderSummary['total'] = $this->orderSummary['subtotal']
            - $this->orderSummary['discount']
            + $this->orderSummary['shipping_cost']
            + $this->orderSummary['tax'];
    }

    private function populateUser(): void
    {
        if ($user = Auth::user()) {
            $this->customer_name = $user->name ?? '';
            $this->customer_email = $user->email ?? '';
            $this->customer_phone = $user->phone ?? '+880';
        }
    }

    private function orderData(): array
    {
        return [
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'shipping_address' => $this->shipping_address,
            'shipping_city' => $this->shipping_city,
            'shipping_state' => $this->shipping_state,
            'shipping_postcode' => $this->shipping_postcode,
            'shipping_country' => $this->shipping_country,
            'subtotal' => $this->orderSummary['subtotal'],
            'discount' => $this->orderSummary['discount'],
            'shipping_cost' => $this->orderSummary['shipping_cost'],
            'tax' => $this->orderSummary['tax'],
            'total' => $this->orderSummary['total'],
            'payment_method' => $this->payment_method,
            'coupon_code' => $this->coupon_code ?: null,
            'payment_details' => json_encode(['notes' => $this->notes]),
        ];
    }

    private function calculateDiscount(float $subtotal): float
    {
        // You may want to integrate real coupon discount logic here
        return $this->orderSummary['discount'] ?? 0;
    }

    private function calculateShipping(float $subtotal): float
    {
        // Free shipping over $100, else $10
        return $subtotal >= 100 ? 0 : 10;
    }

    private function calculateTax(float $subtotal): float
    {
        // 8% tax rate example
        return round($subtotal * 0.08, 2);
    }

    public function render()
    {
        return view('livewire.pages.guest.checkout.index');
    }
}
