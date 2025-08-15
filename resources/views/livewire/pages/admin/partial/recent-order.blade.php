<?php

use Livewire\Volt\Component;
use App\Models\Order;
use Carbon\Carbon;

new class extends Component {
    public $recentOrders = [];

    public function mount()
    {
        $this->loadRecentOrders();
    }

    private function loadRecentOrders()
    {
        $this->recentOrders = Order::with('user')
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'customer' => $order->user?->name ?? 'Guest',
                    'total' => $order->total,
                    'status' => ucfirst($order->status),
                    'date' => Carbon::parse($order->created_at)->format('d M Y, h:i A'),
                ];
            })
            ->toArray();
    }
};
?>

<div class="bg-light p-5 rounded-xs border-0.25 shadow-sm">
    <h2 class="mb-3.5 h6">Recent Orders</h2>

    @if (count($recentOrders) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 ">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium">Order ID</th>
                        <th class="px-4 py-2 text-left font-medium">Customer</th>
                        <th class="px-4 py-2 text-left font-medium">Total</th>
                        <th class="px-4 py-2 text-left font-medium">Status</th>
                        <th class="px-4 py-2 text-left font-medium">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-2">#{{ $order['id'] }}</td>
                            <td class="px-4 py-2">{{ $order['customer'] }}</td>
                            <td class="px-4 py-2">৳ {{ number_format($order['total'], 2) }}</td>
                            <td class="px-4 py-2">
                                <x-common.status-pill :variant="strtolower($order['status'])" :text="strtolower($order['status'])" />
                            </td>
                            <td class="px-4 py-2 des">{{ $order['date'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="min-h-40 flex-center">
            <p class="des italic">No products are low in stock.</p>
        </div>
    @endif
</div>
