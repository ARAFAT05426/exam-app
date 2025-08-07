<?php

namespace App\Livewire\Pages\Guest;

use Livewire\Component;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;

class Checkout extends Component
{
    public $cartItems = [];

    public $orderSummary = [
        'subtotal' => 0,
        'discount' => 0,
        'shipping_cost' => 0,
        'tax' => 0,
        'total' => 0
    ];

    public $customer = [
        'name' => '',
        'email' => '',
        'phone' => ''
    ];

    public $shipping = [
        'country' => '',
        'city' => '',
        'state' => '',
        'postcode' => '',
        'address' => ''
    ];

    public $billing = [
        'country' => '',
        'city' => '',
        'state' => '',
        'postcode' => '',
        'address' => ''
    ];

    public $same_as_billing = false;
    public $payment_method = 'stripe';
    public $coupon_code = '';
    public $notes = '';

    protected $cartService;

    public function __construct()
    {
        $this->cartService = new CartService();
    }

    public function mount()
    {
        $this->cartItems = $this->cartService->toArray();
        $this->calculateOrderSummary();

        // Pre-fill customer info if user is authenticated
        if (Auth::check()) {
            $user = Auth::user();
            $this->customer = [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? ''
            ];
        }
    }

    protected function calculateOrderSummary()
    {
        $subtotal = $this->cartService->total();
        $shipping = $subtotal > 100 ? 0 : 10; // Example shipping logic
        $tax = $subtotal * 0.1; // Example 10% tax

        $this->orderSummary = [
            'subtotal' => $subtotal,
            'discount' => 0, // Will be updated if coupon applied
            'shipping_cost' => $shipping,
            'tax' => $tax,
            'total' => $subtotal + $shipping + $tax
        ];
    }

    public function applyCoupon()
    {
        // Placeholder for coupon logic
        $this->orderSummary['discount'] = 10; // Example $10 discount
        $this->orderSummary['total'] -= $this->orderSummary['discount'];

        session()->flash('coupon_message', 'Coupon applied successfully!');
    }

    public function checkout()
    {
        // This is just UI implementation - no actual checkout logic
        session()->flash('checkout_message', 'Checkout completed successfully!');
        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.pages.guest.checkout');
    }
}
