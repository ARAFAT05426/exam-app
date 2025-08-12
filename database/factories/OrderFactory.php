<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = \App\Models\Order::class;

    public function definition(): array
    {
        // Build between 1 and 4 order items and compute subtotal
        $items = [];
        $subtotal = 0;

        $itemCount = $this->faker->numberBetween(1, 4);
        for ($i = 0; $i < $itemCount; $i++) {
            $price = $this->faker->randomFloat(2, 5, 500); // price between 5 and 500
            $quantity = $this->faker->numberBetween(1, 5);
            $total = round($price * $quantity, 2);

            $items[] = [
                'product_id' => $this->faker->boolean(60) ? $this->faker->numberBetween(1, 200) : null,
                'name' => $this->faker->words($this->faker->numberBetween(1, 3), true),
                'sku' => Str::upper($this->faker->bothify('SKU-??###')),
                'quantity' => $quantity,
                'price' => $price,
                'total' => $total,
            ];

            $subtotal += $total;
        }

        $subtotal = round($subtotal, 2);

        // Discount (sometimes 0)
        $hasDiscount = $this->faker->boolean(30);
        $discount = $hasDiscount ? round($this->faker->randomFloat(2, 1, min(50, $subtotal * 0.5)), 2) : 0.00;

        // Shipping cost & tax
        $shipping_cost = round($this->faker->randomFloat(2, 0, 50), 2);
        $tax_rate = $this->faker->randomFloat(2, 0, 0.18); // 0% - 18%
        $tax = round(($subtotal - $discount) * $tax_rate, 2);

        $total = round($subtotal - $discount + $shipping_cost + $tax, 2);

        // Payment method and status
        $paymentMethods = ['cod', 'paypal', 'stripe', 'sslcommerz', null];
        $payment_method = $this->faker->randomElement($paymentMethods);

        // If COD, more likely unpaid; otherwise randomly paid/unpaid/refunded
        if ($payment_method === 'cod') {
            $payment_status = $this->faker->randomElement(['unpaid', 'unpaid', 'paid']);
        } else {
            $payment_status = $this->faker->randomElement(['unpaid', 'paid', 'refunded']);
        }

        $payment_details = null;
        if ($payment_method && $payment_status === 'paid') {
            $payment_details = [
                'transaction_id' => Str::uuid()->toString(),
                'gateway' => $payment_method,
                'paid_at' => $this->faker->dateTimeBetween('-10 days', 'now')->format('Y-m-d H:i:s'),
                'amount' => $total,
            ];
        }

        // Status and shipped_at
        $statuses = ['pending', 'processing', 'completed', 'cancelled', 'refunded'];
        $status = $this->faker->randomElement($statuses);

        $shipped_at = null;
        if ($status === 'completed') {
            $shipped_at = $this->faker->dateTimeBetween('-7 days', 'now');
        }

        // Optionally associate a user (60% chance) or leave null for guest
        $userFactory = $this->faker->boolean(60) ? \App\Models\User::factory() : null;

        return [
            'user_id' => $userFactory,
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->optional()->safeEmail(),
            'customer_phone' => $this->faker->optional(0.8)->phoneNumber(),

            'shipping_address' => $this->faker->streetAddress(),
            'shipping_city' => $this->faker->city(),
            'shipping_state' => $this->faker->optional()->state(),
            'shipping_postcode' => $this->faker->optional()->postcode(),
            'shipping_country' => $this->faker->country(),

            'items' => $items,

            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping_cost' => $shipping_cost,
            'tax' => $tax,
            'total' => $total,

            'coupon_code' => $this->faker->optional(0.2)->bothify('COUPON-####'),

            'status' => $status,

            'payment_method' => $payment_method,
            'payment_status' => $payment_status,
            'payment_details' => $payment_details,

            'tracking_number' => $this->faker->optional(0.4)->bothify('TRK#######'),
            'shipped_at' => $shipped_at,

            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'updated_at' => now(),
        ];
    }
}
