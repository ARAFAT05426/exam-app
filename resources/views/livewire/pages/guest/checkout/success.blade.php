<?php

use Livewire\Volt\Component;

new class extends Component {
    public ?string $orderNumber = null;

    public function mount()
    {
        // Example: fetch from session or service
        $this->orderNumber = session('order_number', 'ORD-' . strtoupper(uniqid()));
    }
};
?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container min-h-96 flex-center flex-col gap-2.5">
        {{-- Success Icon --}}
        <div class="mx-auto p-5 rounded-full bg-green-100 flex-center">
            <svg class="size-12 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        {{-- Title --}}
        <h1 class="h4 font-playfair text-green-500">Thank you for your order!</h1>

        {{-- Order Number --}}
        <p>
            Your order ID is :
            <span class="italic font-semibold">{{ $orderNumber }}</span>.
        </p>

        {{-- Next Steps --}}
        <p class="max-w-xl text-center des">
            We’ve sent you a confirmation email with your order details.
            You can track your order from your account dashboard.
        </p>

        {{-- Actions --}}
        {{-- <div class="mt-8 flex flex-col sm:flex-row sm:justify-center gap-4">
            <a href="{{ route('home') }}"
                class="inline-block px-6 py-3 rounded-lg bg-green-600 text-white hover:bg-green-700 transition">
                Continue Shopping
            </a>
            <a href="{{ route('account.orders') }}"
                class="inline-block px-6 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                View Orders
            </a>
        </div> --}}
    </div>
</section>
