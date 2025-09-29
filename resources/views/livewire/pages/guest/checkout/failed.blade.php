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
    <div class="container flex-center flex-col gap-2.5">
        {{-- Failure Icon --}}
        <div class="mx-auto p-5 rounded-full bg-red-100 flex-center">
            <svg class="size-12 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>

        {{-- Title --}}
        <h1 class="h4 font-montserrat text-red-500">Order Failed</h1>

        {{-- Order Number --}}
        <p>
            Your order ID is :
            <span class="italic font-semibold">{{ $orderNumber }}</span>.
        </p>

        {{-- Message --}}
        <p class="max-w-xl text-center des">
            Unfortunately, your order could not be processed.
            Please try again after a.
        </p>

        {{-- Actions --}}
        <div class="mt-2.5 flex flex-col sm:flex-row sm:justify-center">
            <a href="{{ route('products.index') }}"
                class="inline-block px-5 py-2.5 rounded-xs border-0.25 hover:bg-gray-50 transition-all">
                Continue Shopping
            </a>
        </div>
    </div>
</section>
