<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Update</title>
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

        .changes-highlight {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 4px;
            padding: 16px;
            margin: 24px 0;
            text-align: left;
        }

        .changes-highlight h3 {
            margin-top: 0;
            margin-bottom: 12px;
            color: #856404;
            text-align: center;
        }

        .change-item {
            margin: 8px 0;
            padding: 8px 0;
            border-bottom: 1px solid #f0e68c;
        }

        .change-item:last-child {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background-color: #ffeaa7;
            color: #856404;
        }

        .status-processing {
            background-color: #74b9ff;
            color: white;
        }

        .status-shipped {
            background-color: #55a3ff;
            color: white;
        }

        .status-delivered {
            background-color: #00b894;
            color: white;
        }

        .status-cancelled {
            background-color: #e17055;
            color: white;
        }

        .payment-paid {
            background-color: #00b894;
            color: white;
        }

        .payment-unpaid {
            background-color: #e17055;
            color: white;
        }

        .payment-partial {
            background-color: #fdcb6e;
            color: #856404;
        }

        .payment-refunded {
            background-color: #6c757d;
            color: white;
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
            <img src="{{ Storage::url($site_setting->logo_path ?? '') }}" alt="Logo" class="logo">
            <h1>Order Update</h1>
            <p class="subtitle">
                Your order #{{ $order->tracking_number }} has been updated.
            </p>
        </div>

        <!-- Changes Highlight -->
        @if (!empty($changes))
            <div class="changes-highlight">
                <h3>What's Changed</h3>

                @if (isset($changes['status_changed']))
                    <div class="change-item">
                        <strong>Order Status:</strong>
                        <span
                            class="status-badge status-{{ $changes['status_changed']['from'] }}">{{ ucfirst($changes['status_changed']['from']) }}</span>
                        →
                        <span
                            class="status-badge status-{{ $changes['status_changed']['to'] }}">{{ ucfirst($changes['status_changed']['to']) }}</span>
                    </div>
                @endif

                @if (isset($changes['payment_status_changed']))
                    <div class="change-item">
                        <strong>Payment Status:</strong>
                        <span
                            class="status-badge payment-{{ $changes['payment_status_changed']['from'] }}">{{ ucfirst($changes['payment_status_changed']['from']) }}</span>
                        →
                        <span
                            class="status-badge payment-{{ $changes['payment_status_changed']['to'] }}">{{ ucfirst($changes['payment_status_changed']['to']) }}</span>
                    </div>
                @endif

                @if (isset($changes['total_changed']))
                    <div class="change-item">
                        <strong>Order Total:</strong>
                        ৳ {{ number_format($changes['total_changed']['from'], 2) }}
                        →
                        ৳ {{ number_format($changes['total_changed']['to'], 2) }}
                    </div>
                @endif
            </div>
        @endif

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
                    <th>Current Status</th>
                    <td><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Payment Status</th>
                    <td><span
                            class="status-badge payment-{{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Payment Method</th>
                    <td>{{ $order->payment_method ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Subtotal</th>
                    <td>৳ {{ number_format($order->subtotal, 2) }}</td>
                </tr>
                @if ($order->discount > 0)
                    <tr>
                        <th>Discount</th>
                        <td>৳ {{ number_format($order->discount, 2) }}</td>
                    </tr>
                @endif
                @if ($order->shipping_cost > 0)
                    <tr>
                        <th>Shipping</th>
                        <td>৳ {{ number_format($order->shipping_cost, 2) }}</td>
                    </tr>
                @endif
                @if ($order->tax > 0)
                    <tr>
                        <th>Tax</th>
                        <td>৳ {{ number_format($order->tax, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <th>Total</th>
                    <td><strong>৳ {{ number_format($order->total, 2) }}</strong></td>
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
