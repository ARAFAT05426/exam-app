<?php

namespace App\Services;

use App\Models\Order;
use App\Mail\{OrderConfirmation, OrderUpdate};
use Illuminate\Support\Facades\{Auth, Mail, Config, Log};
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Create a new order with automatic email confirmation
     */
    public function create(array $data, array $items): Order
    {
        $order = Order::create($this->prepareOrderData($data, $items));

        // Reduce stock for each product
        foreach ($items as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            if ($product) {
                $product->decrement('stock', $item['quantity']); // Reduce stock
            }
        }

        $this->sendConfirmation($order);

        return $order;
    }

    /**
     * Update an existing order with change notifications
     */
    public function update(Order $order, array $data, ?array $items = null): Order
    {
        $original = $this->captureOriginal($order);

        $update = $this->prepareUpdate($order, $data, $items);

        $order->update($update);
        $order->refresh();

        $this->sendUpdate($order, $original);

        return $order;
    }

    /**
     * Update only order status
     */
    public function updateStatus(Order $order, string $status): Order
    {
        $originalStatus = $order->status;

        $order->update(['status' => $status]);

        if ($originalStatus !== $status && $order->customer_email) {
            $this->sendUpdateEmail($order, ['status_changed' => [
                'from' => $originalStatus,
                'to' => $status
            ]]);
        }

        return $order;
    }

    /**
     * Update only payment status
     */
    public function updatePaymentStatus(Order $order, string $paymentStatus): Order
    {
        $originalPaymentStatus = $order->payment_status;

        $order->update(['payment_status' => $paymentStatus]);

        if ($originalPaymentStatus !== $paymentStatus && $order->customer_email) {
            $this->sendUpdateEmail($order, ['payment_status_changed' => [
                'from' => $originalPaymentStatus,
                'to' => $paymentStatus
            ]]);
        }

        return $order;
    }

    /**
     * Check if email configuration is properly set
     */
    private function isEmailConfigured(): bool
    {
        $driver = Config::get('mail.default');

        if (!$driver || $driver === 'array' || $driver === 'log') {
            return false;
        }

        $config = Config::get("mail.mailers.{$driver}");

        if (!$config) {
            return false;
        }

        // Check for common required configurations
        switch ($driver) {
            case 'smtp':
                return !empty($config['host']) && !empty($config['port']);

            case 'ses':
                return !empty($config['key']) && !empty($config['secret']);

            case 'mailgun':
                return !empty($config['domain']) && !empty($config['secret']);

            case 'postmark':
                return !empty($config['token']);

            case 'sendmail':
                return !empty($config['path']);

            default:
                // For other drivers, assume configured if config exists
                return true;
        }
    }

    /**
     * Prepare order data for creation
     */
    private function prepareOrderData(array $data, array $items): array
    {
        return [
            'user_id'           => Auth::id(),
            'customer_name'     => $data['customer_name'],
            'customer_email'    => $data['customer_email'] ?? null,
            'customer_phone'    => $data['customer_phone'] ?? null,
            'shipping_address'  => $data['shipping_address'],
            'shipping_city'     => $data['shipping_city'],
            'shipping_state'    => $data['shipping_state'] ?? null,
            'shipping_postcode' => $data['shipping_postcode'] ?? null,
            'shipping_country'  => $data['shipping_country'],
            'items'             => json_encode($items),
            'subtotal'          => $data['subtotal'],
            'discount'          => $data['discount'] ?? 0,
            'shipping_cost'     => $data['shipping_cost'] ?? 0,
            'tax'               => $data['tax'] ?? 0,
            'total'             => $data['total'],
            'coupon_code'       => $data['coupon_code'] ?? null,
            'status'            => 'pending',
            'payment_method'    => $data['payment_method'] ?? null,
            'payment_status'    => 'unpaid',
            'payment_details'   => $data['payment_details'] ?? null,
            'tracking_number'   => $this->generateTracking(),
        ];
    }

    /**
     * Prepare update data for existing order
     */
    private function prepareUpdate(Order $order, array $data, ?array $items): array
    {
        $update = [
            'customer_name'     => $data['customer_name'] ?? $order->customer_name,
            'customer_email'    => $data['customer_email'] ?? $order->customer_email,
            'customer_phone'    => $data['customer_phone'] ?? $order->customer_phone,
            'shipping_address'  => $data['shipping_address'] ?? $order->shipping_address,
            'shipping_city'     => $data['shipping_city'] ?? $order->shipping_city,
            'shipping_state'    => $data['shipping_state'] ?? $order->shipping_state,
            'shipping_postcode' => $data['shipping_postcode'] ?? $order->shipping_postcode,
            'shipping_country'  => $data['shipping_country'] ?? $order->shipping_country,
            'subtotal'          => $data['subtotal'] ?? $order->subtotal,
            'discount'          => $data['discount'] ?? $order->discount,
            'shipping_cost'     => $data['shipping_cost'] ?? $order->shipping_cost,
            'tax'               => $data['tax'] ?? $order->tax,
            'total'             => $data['total'] ?? $order->total,
            'coupon_code'       => $data['coupon_code'] ?? $order->coupon_code,
            'status'            => $data['status'] ?? $order->status,
            'payment_method'    => $data['payment_method'] ?? $order->payment_method,
            'payment_status'    => $data['payment_status'] ?? $order->payment_status,
            'payment_details'   => $data['payment_details'] ?? $order->payment_details,
        ];

        if ($items !== null) {
            $oldItems = json_decode($order->items, true);
            $this->adjustStock($oldItems, $items);
            $update['items'] = json_encode($items);
        }

        return $update;
    }


    private function adjustStock(array $oldItems, array $newItems): void
    {
        foreach ($newItems as $newItem) {
            $oldItem = collect($oldItems)->firstWhere('product_id', $newItem['product_id']);
            $oldQty = $oldItem['quantity'] ?? 0;
            $diff = $newItem['quantity'] - $oldQty;

            $product = \App\Models\Product::find($newItem['product_id']);
            if ($product && $diff != 0) {
                if ($diff > 0) {
                    // Need to reduce stock (new quantity is higher)
                    $decrementAmount = min($diff, $product->stock);
                    if ($decrementAmount > 0) {
                        $product->decrement('stock', $decrementAmount);
                    }

                    // Log if we couldn't fulfill the full request
                    if ($diff > $product->stock) {
                        Log::warning('Insufficient stock for order update', [
                            'product_id' => $newItem['product_id'],
                            'requested_decrease' => $diff,
                            'available_stock' => $product->stock,
                            'actual_decrease' => $decrementAmount
                        ]);
                    }
                } else {
                    // Need to increase stock (new quantity is lower)
                    $product->increment('stock', abs($diff));
                }
            }
        }
    }

    /**
     * Capture original data for comparison
     */
    private function captureOriginal(Order $order): array
    {
        return [
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'total' => $order->total,
        ];
    }


    /**
     * Handle update notifications if significant changes occurred
     */
    private function sendUpdate(Order $order, array $original): void
    {
        if (!$order->customer_email || !$this->isEmailConfigured()) {
            return;
        }

        $changes = $this->detect($order, $original);

        if (!empty($changes)) {
            $this->sendUpdateEmail($order, $changes);
        }
    }


    /**
     * Detect significant changes that warrant notification
     */
    private function detect(Order $order, array $original): array
    {
        $changes = [];

        if ($order->status !== $original['status']) {
            $changes['status_changed'] = [
                'from' => $original['status'],
                'to' => $order->status
            ];
        }

        if ($order->payment_status !== $original['payment_status']) {
            $changes['payment_status_changed'] = [
                'from' => $original['payment_status'],
                'to' => $order->payment_status
            ];
        }

        if ($order->total != $original['total']) {
            $changes['total_changed'] = [
                'from' => $original['total'],
                'to' => $order->total
            ];
        }

        return $changes;
    }

    /**
     * Send order confirmation email
     */
    private function sendConfirmation(Order $order): void
    {
        if ($order->customer_email && $this->isEmailConfigured()) {
            try {
                Mail::to($order->customer_email)->send(new OrderConfirmation($order));
            } catch (\Exception $e) {
                // Log error but don't fail the order creation
                Log::warning('Failed to send order confirmation email', [
                    'order_id' => $order->id,
                    'customer_email' => $order->customer_email,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Send order update email
     */
    private function sendUpdateEmail(Order $order, array $changes): void
    {
        if ($this->isEmailConfigured()) {
            try {
                Mail::to($order->customer_email)->send(new OrderUpdate($order, $changes));
            } catch (\Exception $e) {
                // Log error but don't fail the order update
                Log::warning('Failed to send order update email', [
                    'order_id' => $order->id,
                    'customer_email' => $order->customer_email,
                    'changes' => $changes,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Generate a unique tracking number
     */
    private function generateTracking(): string
    {
        return 'TRC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
