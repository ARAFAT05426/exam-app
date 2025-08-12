<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderService
{

    public function create(array $data, array $items): Order
    {

        // dd($data);

        return Order::create([
            // User info
            'user_id'           => Auth::id(),

            // Customer info
            'customer_name'     => $data['customer_name'],
            'customer_email'    => $data['customer_email'] ?? null,
            'customer_phone'    => $data['customer_phone'] ?? null,

            // Shipping info
            'shipping_address'  => $data['shipping_address'],
            'shipping_city'     => $data['shipping_city'],
            'shipping_state'    => $data['shipping_state'] ?? null,
            'shipping_postcode' => $data['shipping_postcode'] ?? null,
            'shipping_country'  => $data['shipping_country'],

            // Items
            'items'             => json_encode($items),

            // Financials
            'subtotal'          => $data['subtotal'],
            'discount'          => $data['discount'] ?? 0,
            'shipping_cost'     => $data['shipping_cost'] ?? 0,
            'tax'               => $data['tax'] ?? 0,
            'total'             => $data['total'],

            // Coupon
            'coupon_code'       => $data['coupon_code'] ?? null,

            // Status
            'status'            => 'pending',

            // Payment
            'payment_method'    => $data['payment_method'] ?? null,
            'payment_status'    => 'unpaid',
            'payment_details'   => $data['payment_details'] ?? null,
        ]);
    }
}
