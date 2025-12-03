<?php

use Livewire\Volt\Component;
use App\Models\Review;
use App\Models\Banner;
use App\Models\Page;
use App\Models\Faq;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Package;
use App\Models\Subscription;

new class extends Component {
    public array $stats = [];
    public $subscriptions = [];

    public function mount(): void
    {
        $this->stats = [
            'pages' => Page::count(),
            'banners' => Banner::count(),
            'faqs' => Faq::count(),
            'reviews_total' => Review::count(),
            'reviews_pending' => Review::where('status', 'pending')->count(),
            'blogs' => Blog::count(),
            'blogs_active' => Blog::where('status', 'active')->count(),
            'categories' => Category::count(),
            'packages' => Package::count(),
            'packages_active' => Package::where('status', 'active')->count(),
            'subscriptions_total' => Subscription::count(),
            'subscriptions_active' => Subscription::where('status', 'active')->count(),
        ];

        // Get latest subscriptions with relationships
        $this->subscriptions = Subscription::with(['user', 'package'])
            ->latest()
            ->take(3)
            ->get();
    }
};
?>

<section class="h-full space-y-1.5 md:space-y-2.5 lg:space-y-3.5">
    {{-- Stats Grid - All 12 Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        {{-- Pages --}}
        <x-cards.stat-card title="Total Pages" :value="$stats['pages']"
            icon='<i class="fa-solid fa-file-lines h3 text-white"></i>' iconClass="bg-blue-500"
            description="Static and dynamic pages" />

        {{-- Banners --}}
        <x-cards.stat-card title="Banners" :value="$stats['banners']" icon='<i class="fa-solid fa-image h3 text-white"></i>'
            iconClass="bg-indigo-500" description="Active promotional banners" />

        {{-- FAQs --}}
        <x-cards.stat-card title="FAQs" :value="$stats['faqs']"
            icon='<i class="fa-solid fa-circle-question h3 text-white"></i>' iconClass="bg-green-500"
            description="Frequently asked questions" />

        {{-- Reviews Total --}}
        <x-cards.stat-card title="Total Reviews" :value="$stats['reviews_total']" icon='<i class="fa-solid fa-star h3 text-white"></i>'
            iconClass="bg-yellow-500" description="Customer feedback" />

        {{-- Reviews Pending --}}
        <x-cards.stat-card title="Pending Reviews" :value="$stats['reviews_pending']"
            icon='<i class="fa-solid fa-clock h3 text-white"></i>' iconClass="bg-amber-500"
            description="Awaiting approval" />

        {{-- Blogs Total --}}
        <x-cards.stat-card title="Total Blogs" :value="$stats['blogs']" icon='<i class="fa-solid fa-blog h3 text-white"></i>'
            iconClass="bg-purple-500" description="All blog posts" />

        {{-- Blogs Active --}}
        <x-cards.stat-card title="Active Blogs" :value="$stats['blogs_active']"
            icon='<i class="fa-solid fa-newspaper h3 text-white"></i>' iconClass="bg-violet-500"
            description="Published articles" />

        {{-- Categories --}}
        <x-cards.stat-card title="Categories" :value="$stats['categories']"
            icon='<i class="fa-solid fa-layer-group h3 text-white"></i>' iconClass="bg-teal-500"
            description="Package categories" />

        {{-- Packages Total --}}
        <x-cards.stat-card title="Total Packages" :value="$stats['packages']" icon='<i class="fa-solid fa-box h3 text-white"></i>'
            iconClass="bg-orange-500" description="All packages" />

        {{-- Packages Active --}}
        <x-cards.stat-card title="Active Packages" :value="$stats['packages_active']"
            icon='<i class="fa-solid fa-box-open h3 text-white"></i>' iconClass="bg-red-500"
            description="Available packages" />

        {{-- Subscriptions Total --}}
        <x-cards.stat-card title="Total Subscriptions" :value="$stats['subscriptions_total']"
            icon='<i class="fa-solid fa-credit-card h3 text-white"></i>' iconClass="bg-rose-500"
            description="All subscriptions" />

        {{-- Subscriptions Active --}}
        <x-cards.stat-card title="Active Subscriptions" :value="$stats['subscriptions_active']"
            icon='<i class="fa-solid fa-circle-check h3 text-white"></i>' iconClass="bg-pink-500"
            description="Currently active" />
    </div>

    {{-- Latest Subscriptions Table --}}
    <div class="bg-background border-0.25 border-dashed p-5">
        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-rose-500"></i>
            Latest Subscriptions
        </h3>
        <div class="custom-scroll overflow-x-auto">
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">User</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Package</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Price</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Billing</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Payment Method</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $index => $subscription)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ $subscription->user->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $subscription->package->name ?? 'Deleted Package' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold">
                                ৳{{ number_format($subscription->price, 2) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed capitalize">
                                {{ str_replace('_', ' ', $subscription->billing_interval) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed capitalize">
                                {{ $subscription->payment_method ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                <x-common.status-pill :variant="strtolower($subscription->status)" :text="ucfirst($subscription->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $subscription->created_at->format('Y-m-d | H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No subscriptions yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
            integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
@endonce
