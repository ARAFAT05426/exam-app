<x-guest-layout>
    {{-- Breadcrumb --}}
    <x-breadcrumb :title="'Track Order'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Track Order']]" />

    {{-- Main Content --}}
    <section class="py-8 sm:py-10 md:py-12 xl:py-16">
        <div class="container flex-center">
            <div class="w-full max-w-md p-5 md:p-8 lg:p-10 border-0.25">
                <form method="GET" class="space-y-3.5">
                    <x-fields.text-field label="Order ID" name="order_id" placeholder="Enter your order ID" required
                        class="w-full" />

                    <x-fields.text-field label="Email Address" name="email" type="email"
                        placeholder="Enter the email used during checkout" required class="w-full" />

                    <button type="submit" class="w-full btn-primary py-3.5 rounded-xs">
                        Track Order
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-guest-layout>
