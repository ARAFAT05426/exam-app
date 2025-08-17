<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <style>
        body {
            text-align: center;
            font-family: serif;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
            background-color: #f5f5f5;
        }

        .container {
            width: 100%;
            max-width: 640px;
            margin: 0 auto;
            padding: 32px;
            background-color: white;
            border: 1px solid #e5e5e5;
            border-radius: 2px;
        }

        .header {
            margin-bottom: 20px;
            text-align: center;
        }

        .logo {
            margin-bottom: 10px;
            height: 56px;
        }

        h1 {
            font-size: 2rem;
            margin: 0;
        }

        @media (min-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }
        }

        @media (min-width: 1024px) {
            h1 {
                font-size: 3rem;
            }
        }

        .subtitle {
            padding-top: 6px;
            opacity: 0.75;
            text-align: center;
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            letter-spacing: 0.05em;
            text-align: left;
        }

        .order-table th,
        .order-table td {
            padding: 8px;
            border: 1px solid #e5e5e5;
        }

        .order-table th {
            font-weight: 600;
        }

        .shipping-info {
            margin-bottom: 20px;
        }

        .shipping-info h4 {
            font-weight: 400;
            font-size: 1.25rem;
            margin-bottom: 0;
        }

        .shipping-info p {
            text-align: center;
            opacity: 0.8;
        }

        .button-container {
            text-align: center;
            margin-bottom: 24px;
        }

        .track-button {
            display: inline-block;
            background-color: #22c55e;
            color: white;
            font-weight: 500;
            padding: 12px 24px;
            border-radius: 2px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .track-button:hover {
            background-color: #16a34a;
        }

        .footer {
            text-align: center;
            font-size: 0.875rem;
            opacity: 0.75;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('storage/logos/' . $site_setting->logo_path) }}" alt="Logo" class="logo">
            <h1 style="text-align: center;">Thank you for your order, {{ $order->customer_name }}!</h1>
            <p class="subtitle">
                Your order has been successfully placed. Our executive will contact you soon for final confirmation.
            </p>
        </div>

        <!-- Order Info -->
        <div>
            <table class="order-table">
                <tr>
                    <th>Order ID</th>
                    <td>{{ $order->id }}</td>
                </tr>
                <tr>
                    <th>Tracking Number</th>
                    <td>{{ $order->tracking_number }}</td>
                </tr>
                <tr>
                    <th>Payment Method</th>
                    <td>{{ $order->payment_method ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Payment Status</th>
                    <td>{{ ucfirst($order->payment_status) }}</td>
                </tr>
                <tr>
                    <th>Subtotal</th>
                    <td>৳ {{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <th>Discount</th>
                    <td>৳ {{ number_format($order->discount ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Shipping</th>
                    <td>৳ {{ number_format($order->shipping_cost ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Tax</th>
                    <td>৳ {{ number_format($order->tax ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td>৳ {{ number_format($order->total ?? 0, 2) }}</td>
                </tr>
            </table>
        </div>
        <!-- Shipping -->
        <div class="shipping-info">
            <h4><strong>Shipping Address</strong></h4>
            <p style="transform: translateY(-1rem);">
                {{ $order->shipping_address }}, {{ $order->shipping_city }}
                {{ $order->shipping_state ? ', ' . $order->shipping_state : '' }},
                {{ $order->shipping_country }} {{ $order->shipping_postcode ?? '' }}
            </p>
        </div>

        <!-- Button -->
        <div class="button-container">
            <a href="{{ route('track-order') }}" class="track-button">Track Your Order</a>
        </div>

        <!-- Footer -->
        <div class="footer">
            <span>
                Thanks, {{ $site_setting->site_name ?? config('app.name') }}<br>
            </span>
            &copy; {{ date('Y') }} {{ $site_setting->site_name ?? config('app.name') }}. All rights reserved.
        </div>
    </div>
</body>

</html>
