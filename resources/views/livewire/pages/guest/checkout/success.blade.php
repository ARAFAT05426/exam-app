<?php

use Livewire\Volt\Component;
use Illuminate\Http\Request;

new class extends Component {
    public ?string $order = null;

    public function mount(Request $request)
    {
        // Get order id from query string (?order=23)
        $this->order = $request->query('order');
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
        <h1 class="h4 font-montserrat text-green-500">Thank you for your order!</h1>

        {{-- Order Number --}}
        <p class="italic">
            Your order ID is :
            <span class="font-semibold">{{ $order }}</span>.
        </p>

        {{-- Next Steps --}}
        <p class="max-w-xl text-center des">
            We’ve sent you a confirmation email with your order details.
            You can track your order from <a class="italic underline" href="{{ route('track-order') }}">track order</a>.
        </p>
    </div>
</section>
