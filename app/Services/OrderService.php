<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $items = collect($data['items']);

            $subtotal = $items->sum(fn($item) => $item['price'] * $item['quantity']);
            $discount = $data['discount'] ?? 0;
            $shipping = $data['shipping_cost'] ?? 0;
            $tax = $data['tax'] ?? 0;
            $total = $subtotal - $discount + $shipping + $tax;

            $order = Order::create([
                'user_id'           => $data['user_id'] ?? null,
                'customer_name'     => $data['customer_name'],
                'customer_email'    => $data['customer_email'] ?? null,
                'customer_phone'    => $data['customer_phone'] ?? null,

                'shipping_address'  => $data['shipping_address'],
                'shipping_city'     => $data['shipping_city'],
                'shipping_state'    => $data['shipping_state'] ?? null,
                'shipping_postcode' => $data['shipping_postcode'] ?? null,
                'shipping_country'  => $data['shipping_country'],

                'billing_address'   => $data['billing_address'] ?? $data['shipping_address'],
                'billing_city'      => $data['billing_city'] ?? $data['shipping_city'],
                'billing_state'     => $data['billing_state'] ?? $data['shipping_state'],
                'billing_postcode'  => $data['billing_postcode'] ?? $data['shipping_postcode'],
                'billing_country'   => $data['billing_country'] ?? $data['shipping_country'],

                'items'             => $items,
                'subtotal'          => $subtotal,
                'discount'          => $discount,
                'shipping_cost'     => $shipping,
                'tax'               => $tax,
                'total'             => $total,

                'coupon_code'       => $data['coupon_code'] ?? null,
                'status'            => 'pending',
                'payment_method'    => $data['payment_method'] ?? null,
                'payment_status'    => 'unpaid',
                'payment_details'   => $data['payment_details'] ?? null,

                'tracking_number'   => Str::uuid(), // or use your own logic
                'shipped_at'        => null,
            ]);

            return $order;
        });
    }

    public function updatePayment(Order $order, string $status, array $details = []): Order
    {
        $order->update([
            'payment_status'  => $status,
            'payment_details' => $details,
        ]);

        return $order;
    }

    public function markAsShipped(Order $order, string $trackingNumber): Order
    {
        $order->update([
            'tracking_number' => $trackingNumber,
            'shipped_at'      => now(),
            'status'          => 'processing',
        ]);

        return $order;
    }

    public function cancel(Order $order): Order
    {
        $order->update(['status' => 'cancelled']);
        return $order;
    }

    public function complete(Order $order): Order
    {
        $order->update(['status' => 'completed']);
        return $order;
    }
}
