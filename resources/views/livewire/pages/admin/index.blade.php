<?php
use Livewire\Volt\Component;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\ProductBrand;
use App\Models\ProductCategory;
use Carbon\Carbon;

new class extends Component {
    public array $mainStats = [];
    public array $secondaryStats = [];

    public function mount()
    {
        $this->loadStats();
    }

    private function loadStats()
    {
        $currentPeriod = Carbon::now()->subDays(30);
        $previousPeriod = Carbon::now()->subDays(60);

        // Current month data
        $currentUsers = User::where('created_at', '>=', $currentPeriod)->count();
        $currentOrders = Order::where('created_at', '>=', $currentPeriod)->count();
        $currentRevenue = Order::where('created_at', '>=', $currentPeriod)->sum('total') ?? 0;

        // Previous month data
        $previousUsers = User::whereBetween('created_at', [$previousPeriod, $currentPeriod])->count();
        $previousOrders = Order::whereBetween('created_at', [$previousPeriod, $currentPeriod])->count();
        $previousRevenue = Order::whereBetween('created_at', [$previousPeriod, $currentPeriod])->sum('total') ?? 0;

        // All stats combined for the stats component
        $this->mainStats = [
            'users' => [
                'total' => User::count(),
                'growth' => $this->calculateGrowth($currentUsers, $previousUsers),
                'label' => 'Total Users',
                'icon' => 'users',
                'color' => 'blue',
                'type' => 'primary',
            ],
            'revenue' => [
                'total' => Order::sum('total') ?? 0,
                'growth' => $this->calculateGrowth($currentRevenue, $previousRevenue),
                'label' => 'Total Revenue',
                'icon' => 'currency',
                'color' => 'green',
                'prefix' => '৳',
                'type' => 'primary',
            ],
            'orders' => [
                'total' => Order::count(),
                'growth' => $this->calculateGrowth($currentOrders, $previousOrders),
                'label' => 'Total Orders',
                'icon' => 'shopping-bag',
                'color' => 'purple',
                'type' => 'primary',
            ],
            'products' => [
                'total' => Product::count(),
                'in_stock' => Product::inStock()->count(),
                'label' => 'Products',
                'icon' => 'package',
                'color' => 'indigo',
                'type' => 'primary',
            ],
            'pending_orders' => [
                'total' => Order::where('status', 'pending')->count(),
                'label' => 'Pending Orders',
                'description' => 'Need attention',
                'icon' => 'clock',
                'color' => 'yellow',
                'type' => 'secondary',
            ],
            'brands' => [
                'total' => ProductBrand::count(),
                'label' => 'Brands',
                'description' => 'Available',
                'icon' => 'tag',
                'color' => 'orange',
                'type' => 'secondary',
            ],
            'categories' => [
                'total' => ProductCategory::count(),
                'label' => 'Categories',
                'description' => 'Active',
                'icon' => 'grid',
                'color' => 'teal',
                'type' => 'secondary',
            ],
        ];

        // Keep secondary stats separate for any other use
        $this->secondaryStats = array_filter($this->mainStats, fn($stat) => $stat['type'] === 'secondary');
    }

    private function calculateGrowth($current, $previous): float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100 : 0; // If no previous data but current exists, show 100% growth
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
};
?>

<section class="space-y-5">
    {{-- All Stats Cards - Primary and Secondary --}}
    <livewire:pages.admin.partial.stats :stats="$mainStats" />

    {{-- Data Tables --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <livewire:pages.admin.partial.recent-order />
        <livewire:pages.admin.partial.low-stock />
    </div>
</section>
