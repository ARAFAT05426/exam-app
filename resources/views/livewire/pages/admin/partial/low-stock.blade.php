<?php

use Livewire\Volt\Component;
use App\Models\Product;

new class extends Component {
    public $lowStockProducts = [];
    public $threshold = 5; // Stock level to trigger low stock warning

    public function mount()
    {
        $this->loadLowStockProducts();
    }

    private function loadLowStockProducts()
    {
        $this->lowStockProducts = Product::with(['brand', 'category'])
            ->where(function ($query) {
                $query->where('stock', '<', $this->threshold)->orWhere('status', 'out_of_stock');
            })
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get()
            ->map(function ($product) {
                $status = $product->status === 'out_of_stock' ? 'Out of Stock' : ($product->stock < $this->threshold ? 'Low Stock' : 'In Stock');

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'brand' => $product->brand?->name ?? 'N/A',
                    'category' => $product->category?->name ?? 'N/A',
                    'stock' => $product->stock,
                    'status' => $status,
                ];
            })
            ->toArray();
    }
};
?>

<div class="bg-white p-5 border-0.25 rounded-xs shadow-sm">
    <h2 class="mb-3.5 h6">Low Stock Products</h2>

    @if (count($lowStockProducts) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left font-medium">Product</th>
                        <th class="px-4 py-2 text-left font-medium">Brand</th>
                        <th class="px-4 py-2 text-left font-medium">Category</th>
                        <th class="px-4 py-2 text-left font-medium">Stock</th>
                        <th class="px-4 py-2 text-left font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($lowStockProducts as $product)
                        <tr>
                            <td class="px-4 py-2">{{ Str::limit($product['name'], 15) }}</td>
                            <td class="px-4 py-2">{{ Str::limit($product['brand'], 15) }}</td>
                            <td class="px-4 py-2">{{ Str::limit($product['category'], 15) }}</td>
                            <td class="px-4 py-2">{{ $product['stock'] }}</td>
                            <td class="px-4 py-2">
                                <x-common.status-pill :variant="strtolower($product['status'])" :text="strtolower($product['status'])" />
                            </td>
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
