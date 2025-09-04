<?php

namespace App\Livewire\Pages\Admin\Orders;

use App\Models\{Order, User, Product};
use App\Services\OrderService;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Edit extends Component
{
    public Order $order;

    // Customer info
    public ?int $user_id = null;
    public string $customer_name = '';
    public ?string $customer_email = null;
    public ?string $customer_phone = null;

    // Shipping info
    public string $shipping_address = '';
    public string $shipping_city = '';
    public ?string $shipping_state = null;
    public ?string $shipping_postcode = null;
    public string $shipping_country = '';

    // Order details
    public array $items = [];
    public float $subtotal = 0;
    public float $discount = 0;
    public float $shipping_cost = 0;
    public float $tax = 0;
    public float $total = 0;
    public ?string $coupon_code = null;

    // Status
    public string $status = 'pending';
    public ?string $payment_method = null;
    public string $payment_status = 'unpaid';
    public ?string $tracking_number = null;

    public array $users = [];
    public array $products = [];

    protected OrderService $orderService;

    public function boot(OrderService $orderService): void
    {
        $this->orderService = $orderService;
    }

    public function mount(Order $order): void
    {
        $this->order = $order;
        $this->loadReferenceData();
        $this->populateFromOrder();
    }

    protected function rules(): array
    {
        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_state' => ['nullable', 'string', 'max:255'],
            'shipping_postcode' => ['nullable', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'exists:products,id'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'],
            'coupon_code' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['pending', 'processing', 'shipped', 'delivered', 'cancelled'])],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid', 'partial', 'refunded'])],
            'tracking_number' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function addItem(): void
    {
        $this->items[] = [
            'product_id' => null,
            'name' => '',
            'price' => 0,
            'quantity' => 1,
        ];
    }

    public function removeItem(int $index): void
    {
        if (count($this->items) > 1) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
        $this->calculateTotals();
    }

    public function updatedItems(): void
    {
        $this->calculateTotals();
    }

    public function updatedDiscount(): void
    {
        $this->calculateTotals();
    }

    public function updatedShippingCost(): void
    {
        $this->calculateTotals();
    }

    public function updatedTax(): void
    {
        $this->calculateTotals();
    }

    public function selectProduct(int $index, int $productId): void
    {
        $product = collect($this->products)->firstWhere('id', $productId);
        if ($product) {
            $this->items[$index]['name'] = $product['name'];
            $this->items[$index]['price'] = $product['price'];
        }
        $this->calculateTotals();
    }

    public function update(): void
    {
        try {
            $validated = $this->validate();

            // Use OrderService for update with email notifications
            $this->orderService->update($this->order, $validated, $this->items);

            session()->flash('success', 'Order updated successfully! Customer has been notified via email if there were significant changes.');

            redirect()->route('admin.orders.index');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Order update failed', [
                'order_id' => $this->order->id ?? null,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Something went wrong. Please try again later.',
            ]);
        }
    }

    private function loadReferenceData(): void
    {
        $this->users = User::select('id', 'name', 'email')->get()->toArray();
        $this->products = Product::select('id', 'name', 'price')->get()->toArray();
    }

    private function populateFromOrder(): void
    {
        // Customer info
        $this->user_id = $this->order->user_id;
        $this->customer_name = $this->order->customer_name;
        $this->customer_email = $this->order->customer_email;
        $this->customer_phone = $this->order->customer_phone;

        // Shipping info
        $this->shipping_address = $this->order->shipping_address;
        $this->shipping_city = $this->order->shipping_city;
        $this->shipping_state = $this->order->shipping_state;
        $this->shipping_postcode = $this->order->shipping_postcode;
        $this->shipping_country = $this->order->shipping_country;

        // Order details
        $this->items = $this->order->items ? json_decode($this->order->items, true) : [];
        $this->subtotal = $this->order->subtotal;
        $this->discount = $this->order->discount;
        $this->shipping_cost = $this->order->shipping_cost;
        $this->tax = $this->order->tax;
        $this->total = $this->order->total;
        $this->coupon_code = $this->order->coupon_code;

        // Status
        $this->status = $this->order->status;
        $this->payment_method = $this->order->payment_method;
        $this->payment_status = $this->order->payment_status;
        $this->tracking_number = $this->order->tracking_number;

        // Ensure we have at least one item for editing
        if (empty($this->items)) {
            $this->addItem();
        }
    }

    private function calculateTotals(): void
    {
        $this->subtotal = collect($this->items)->sum(fn($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1));
        $this->total = $this->subtotal - ($this->discount ?? 0) + ($this->shipping_cost ?? 0) + ($this->tax ?? 0);
    }

    public function render()
    {
        return view('livewire.pages.admin.orders.edit');
    }
}
