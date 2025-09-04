<?php
use Livewire\Volt\Component;
use App\Models\Order;
use App\Models\User;

new class extends Component {
    public $totalOrderAmount;
    public $totalPoints;
    public $totalOrders;
    public $lastOrder;
    public $user;
    public $averageOrderValue;
    public $pendingOrders;
    public $completedOrders;

    public function mount()
    {
        $this->user = auth()->user();
        $userId = $this->user->id;

        // Basic order statistics
        $orders = Order::where('user_id', $userId);
        $this->totalOrderAmount = $orders->sum('total');
        $this->totalOrders = $orders->count();
        $this->averageOrderValue = $this->totalOrders > 0 ? $this->totalOrderAmount / $this->totalOrders : 0;

        // Order status counts
        $this->pendingOrders = $orders->where('status', 'pending')->count();
        $this->completedOrders = $orders->where('status', 'completed')->count();

        // Points calculation (1 point per $5 spent)
        $this->totalPoints = floor($this->totalOrderAmount / 5);

        // Latest order
        $this->lastOrder = $orders->latest()->first();
    }

    public function getFullAddressProperty()
    {
        $addressParts = array_filter([$this->user->address, $this->user->city, $this->user->state, $this->user->country, $this->user->postal_code]);
        return !empty($addressParts) ? implode(', ', $addressParts) : 'Not provided';
    }
}; ?>

<section class="space-y-5">
    {{-- Greeting --}}
    <div>
        <h2 class="h4">Hello, {{ ucwords($user->name) }}!</h2>
        <p class="mt-1 des">
            From your My Account Dashboard you have the ability to view a snapshot of your recent account activity
            and update your account information.
        </p>
    </div>

    {{-- Complete Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Total Spent --}}
        <div class="p-5 bg-gradient-to-r from-blue-50 to-blue-100 rounded-xs border-0.25 border-blue-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-blue-700">৳ {{ number_format($totalOrderAmount, 2) }}</h3>
                    <p class="text-sm text-blue-600">Total Spent</p>
                </div>
                <div class="text-blue-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total Orders --}}
        <div class="p-5 bg-gradient-to-r from-green-50 to-green-100 rounded-xs border-0.25 border-green-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-green-700">{{ $totalOrders }}</h3>
                    <p class="text-sm text-green-600">Total Orders</p>
                </div>
                <div class="text-green-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Average Order Value --}}
        <div class="p-5 bg-gradient-to-r from-orange-50 to-orange-100 rounded-xs border-0.25 border-orange-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-orange-700">৳ {{ number_format($averageOrderValue, 2) }}</h3>
                    <p class="text-sm text-orange-600">Average Order</p>
                </div>
                <div class="text-orange-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Reward Points --}}
        <div class="p-5 bg-gradient-to-r from-purple-50 to-purple-100 rounded-xs border-0.25 border-purple-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-purple-700">{{ $totalPoints }}</h3>
                    <p class="text-sm text-purple-600">Reward Points</p>
                </div>
                <div class="text-purple-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Order Status Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="p-5 bg-yellow-50 border border-yellow-200 rounded-xs">
            <div class="flex items-center">
                <div class="text-yellow-500 mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h4 class="h6 text-yellow-700">{{ $pendingOrders }}</h4>
                    <p class="text-sm text-yellow-600">Pending Orders</p>
                </div>
            </div>
        </div>

        <div class="p-5 bg-green-50 border border-green-200 rounded-xs">
            <div class="flex items-center">
                <div class="text-green-500 mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h4 class="h6 text-green-700">{{ $completedOrders }}</h4>
                    <p class="text-sm text-green-600">Completed Orders</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Account Information --}}
    <div class="bg-white border rounded-xs shadow-sm">
        <div class="p-5 border-b bg-gray-50">
            <h4 class="h6">Account Information</h4>
        </div>
        <div class="p-5 space-y-3">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="h8 font-semibold">Full Name</label>
                    <p class="des">{{ $user->name }}</p>
                </div>
                <div>
                    <label class="h8 font-semibold">Email</label>
                    <p class="des">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="h8 font-semibold">Phone</label>
                    <p class="des">{{ $user->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="h8 font-semibold">Role</label>
                    <p class="des capitalize">{{ $user->role }}</p>
                </div>
            </div>
            <div>
                <label class="h8 font-semibold">Address</label>
                <p class="des">{{ $this->fullAddress }}</p>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="#" class="p-5 text-center bg-blue-50 hover:bg-blue-100 rounded-xs transition-colors">
            <div class="text-blue-600 mb-2">
                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <span class="text-sm font-medium text-blue-800">Edit Profile</span>
        </a>

        <a href="#" class="p-5 text-center bg-green-50 hover:bg-green-100 rounded-xs transition-colors">
            <div class="text-green-600 mb-2">
                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H8 font-semibolda2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
            </div>
            <span class="text-sm font-medium text-green-800">View Orders</span>
        </a>

        <a href="#" class="p-5 text-center bg-purple-50 hover:bg-purple-100 rounded-xs transition-colors">
            <div class="text-purple-600 mb-2">
                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                    </path>
                </svg>
            </div>
            <span class="text-sm font-medium text-purple-800">Wishlist</span>
        </a>

        <a href="#" class="p-5 text-center bg-orange-50 hover:bg-orange-100 rounded-xs transition-colors">
            <div class="text-orange-600 mb-2">
                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <span class="text-sm font-medium text-orange-800">Settings</span>
        </a>
    </div>
</section>
