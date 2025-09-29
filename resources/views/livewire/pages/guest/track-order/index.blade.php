<?php
use Livewire\Volt\Component;
use App\Models\Order;

new class extends Component {
    public string $order_id = '';
    public string $email = '';
    public string $tracking_number = '';
    public ?Order $order = null;
    public string $error = '';

    public function trackOrder()
    {
        $this->validate([
            'order_id' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'tracking_number' => 'nullable|string|max:255',
        ]);

        $this->reset('error', 'order');

        // Check if at least one search criterion is provided
        if (empty($this->tracking_number) && empty($this->order_id)) {
            $this->error = 'Please enter either an Order ID or Tracking Number to search.';
            return;
        }

        $query = Order::query();

        // Priority 1: Search by tracking number (most specific)
        if (!empty($this->tracking_number)) {
            $query->where('tracking_number', trim($this->tracking_number));
        }
        // Priority 2: Search by order ID with optional email filter
        elseif (!empty($this->order_id)) {
            $query->where('id', trim($this->order_id));

            // If email is provided, add it as an additional filter for security
            if (!empty($this->email)) {
                $query->where('customer_email', trim($this->email));
            }
        }

        $this->order = $query->first();

        if (!$this->order) {
            $this->setErrorMessage();
        }
    }

    private function setErrorMessage()
    {
        if (!empty($this->tracking_number)) {
            $this->error = 'No order found with the provided tracking number. Please verify and try again.';
        } elseif (!empty($this->email)) {
            $this->error = 'No order found matching the provided Order ID and email address.';
        } else {
            $this->error = 'No order found with the provided Order ID. Try adding your email address for better results.';
        }
    }

    public function resetSearch()
    {
        $this->reset('order_id', 'email', 'tracking_number', 'order', 'error');
    }

    public function updatedOrderId()
    {
        $this->reset('error');
    }

    public function updatedEmail()
    {
        $this->reset('error');
    }

    public function updatedTrackingNumber()
    {
        $this->reset('error');
    }
};
?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container flex-center">
        @if (!$order)
            {{-- Search Form --}}
            <div class="w-full max-w-md p-5 md:p-8 lg:p-10 border-0.25">
                <form wire:submit="trackOrder" class="space-y-4">
                    {{-- Tracking Number Option --}}
                    <div class="space-y-1.5">
                        <label class="block font-medium tracking-wide text-base lg:text-lg">
                            Tracking Number
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" wire:model.live="tracking_number" placeholder="Enter tracking number"
                            class="w-full px-3 py-2 border-0.25 focus:outline-none focus:ring-0" />
                        @error('tracking_number')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- OR Divider --}}
                    <div class="flex items-center my-2.5">
                        <div class="flex-1 border-t-0.25"></div>
                        <span class="px-3 des">OR</span>
                        <div class="flex-1 border-t-0.25"></div>
                    </div>

                    {{-- Order ID Option --}}
                    <div class="space-y-1.5">
                        <label class="block font-medium tracking-wide text-base lg:text-lg">
                            Order ID
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" wire:model.live="order_id" placeholder="Enter your order ID"
                            class="w-full px-3 py-2 border-0.25 focus:outline-none focus:ring-0"
                            :disabled="$wire.tracking_number !== ''" />
                        @error('order_id')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email Address (Optional) --}}
                    <div class="space-y-1.5">
                        <label class="block font-medium tracking-wide text-base lg:text-lg">
                            Email Address
                        </label>
                        <input type="email" wire:model.live="email" placeholder="Enter your email address"
                            class="w-full px-3 py-2 border-0.25 focus:outline-none focus:ring-0"
                            :disabled="$wire.tracking_number !== ''" />
                        @error('email')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                        @if (!empty($tracking_number))
                            <p class="mt-1 text-xs italic">Email not required when using tracking number</p>
                        @elseif(!empty($order_id) && empty($email))
                            <p class="mt-1 text-xs italic">Adding email improves search accuracy</p>
                        @endif
                    </div>

                    @if ($error)
                        <div class="p-3.5 bg-red-50 border-0.25 border-red-200 rounded-xs text-red-700 text-sm">
                            {{ $error }}
                        </div>
                    @endif

                    <button type="submit" class="w-full btn-primary py-2.5 rounded-xs" wire:loading.attr="disabled">
                        <span wire:loading.remove>Track Order</span>
                        <span wire:loading>Searching...</span>
                    </button>
                </form>

                {{-- Help Text --}}
                <div class="mt-2.5 des text-center italic">
                    <p>Enter your tracking number for fastest results, or use your order ID with email for verification.
                    </p>
                </div>
            </div>
        @else
            {{-- Order Details --}}
            <div class="w-full space-y-3.5">
                {{-- Header --}}
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3.5">
                    <div>
                        <h2 class="h6 font-montserrat">Order #{{ $order->id }}</h2>
                        <p class="des italic">Placed on {{ $order->created_at->format('M j, Y') }}</p>
                    </div>
                    <button wire:click="resetSearch"
                        class="px-3.5 py-1.5 text-sm border-0.25 rounded-xs hover:bg-gray-50">
                        New Search
                    </button>
                </div>

                {{-- Status --}}
                <div class="p-5 space-y-2.5 border-0.25 rounded-xs">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                        <h3 class="h6 font-montserrat">Order Status</h3>
                        <div class="flex flex-wrap gap-2">
                            <x-common.status-pill :variant="strtolower($order->status)" :text="strtolower($order->status)" />
                            <div class="flex items-center gap-1.5">
                                Payment:
                                <x-common.status-pill :variant="strtolower($order->payment_status)" :text="strtolower($order->payment_status)" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    {{-- Customer Info --}}
                    <div class="p-5 space-y-2.5 border-0.25 rounded-xs">
                        <h3 class="h6 font-montserrat">Customer</h3>
                        <div class="space-y-0.5">
                            <p class="font-medium">{{ $order->customer_name }}</p>
                            @if ($order->customer_email)
                                <p class="des">{{ $order->customer_email }}</p>
                            @endif
                            @if ($order->customer_phone)
                                <p class="des">{{ $order->customer_phone }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Shipping Address --}}
                    <div class="p-5 space-y-2.5 border-0.25 rounded-xs">
                        <h3 class="h6 font-montserrat">Shipping Address</h3>
                        <div class="text-sm space-y-1">
                            <p>{{ $order->shipping_address }}</p>
                            <p>{{ $order->shipping_city }}@if ($order->shipping_state)
                                    , {{ $order->shipping_state }}
                                @endif
                            </p>
                            @if ($order->shipping_postcode)
                                <p>{{ $order->shipping_postcode }}</p>
                            @endif
                            <p class="font-medium">{{ $order->shipping_country }}</p>
                        </div>
                    </div>
                </div>

                {{-- Order Items --}}
                @php
                    $items = is_string($order->items) ? json_decode($order->items, true) : $order->items ?? [];
                @endphp


                @if (count($items) > 0)
                    <div class="p-5 space-y-2.5 border-0.25 rounded-xs">
                        <div class="space-y-0.5">
                            @foreach ($items as $item)
                                <div class="flex-between py-1.5 border-b-0.25 last:border-b-0">
                                    <div>
                                        <p class="h7 capitalize">{{ $item['name'] ?? 'Product' }}</p>
                                        <p class="des italic">Qty: {{ $item['quantity'] ?? 1 }}</p>
                                    </div>
                                    <p class="h6 font-montserrat">
                                        ৳ {{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif


                {{-- Order Summary --}}
                <div class="p-5 space-y-2.5 border-0.25 rounded-xs">
                    <h3 class="h6 font-montserrat">Order Summary</h3>
                    <div class="space-y-0.5">
                        <div class="flex-between">
                            <span>Subtotal</span>
                            <span>৳ {{ number_format($order->subtotal ?? 0, 2) }}</span>
                        </div>
                        @if (($order->discount ?? 0) > 0)
                            <div class="flex-between text-green-500">
                                <span>Discount</span>
                                <span>-৳ {{ number_format($order->discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex-between">
                            <span>Shipping</span>
                            <span>
                                @if (($order->shipping_cost ?? 0) > 0)
                                    ৳ {{ number_format($order->shipping_cost, 2) }}
                                @else
                                    Free
                                @endif
                            </span>
                        </div>
                        @if (($order->tax ?? 0) > 0)
                            <div class="flex-between">
                                <span>Tax</span>
                                <span>৳ {{ number_format($order->tax, 2) }}</span>
                            </div>
                        @endif
                        <div class="pt-2.5 flex-between h7 font-montserrat border-t-0.25">
                            <span>Total</span>
                            <span>৳ {{ number_format($order->total ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
