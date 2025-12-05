<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Subscription;

new class extends Component {
    use WithPagination;

    public User $user;

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function with(): array
    {
        return [
            'subscriptions' => Subscription::where('user_id', $this->user->id)
                ->with(['user', 'package'])
                ->latest()
                ->paginate(10),
        ];
    }
}; ?>

<section class="bg-background p-5 space-y-5">
    <div class="flex-between">
        <div class="space-y-1.5">
            <h1 class="h4 font-montserrat">User Details</h1>
            <p class=" italic">User account information</p>
        </div>
        <div class="bg-primary/25 px-3.5 py-1.5 backdrop-blur-sm rounded-xs">
            <span class="text-primary font-medium">ID: #{{ $user->id }}</span>
        </div>
    </div>
    <div class="space-y-5">

        <div class="grid lg:grid-cols-2 gap-5">
            <!-- Personal Information Card -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Personal Information
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Name:</span>
                        <span class="">{{ $user->name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Email:</span>
                        <span class="">{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Role:</span>
                        <span
                            class="px-2 py-1 text-xs rounded
                            @if ($user->role === 'admin') bg-red-100 text-red-800
                            @elseif ($user->role === 'teacher') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                        </path>
                    </svg>
                    Contact Details
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Phone:</span>
                        <span class="">{{ $user->phone ?? 'Not provided' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Email Verified:</span>
                        <span class="">{{ $user->email_verified_at ? 'Yes' : 'No' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Address Information Card -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 flex items-center">
                <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Address Information
            </h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Address:</span>
                        <span class="">{{ $user->address ?? 'Not provided' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">City:</span>
                        <span class="">{{ $user->city ?? 'Not provided' }}</span>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">State:</span>
                        <span class="">{{ $user->state ?? 'Not provided' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Postal Code:</span>
                        <span class="">{{ $user->postal_code ?? 'Not provided' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-5 flex-between rounded-xs border-0.25">
            <span class="text-base font-medium">Joined:</span>
            <span class="">{{ $user->created_at->format('d M Y, H:i') }}</span>
        </div>

        <!-- User Subscriptions -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 flex items-center">
                <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                    </path>
                </svg>
                Subscription History
            </h3>

            <div class="custom-scroll overflow-x-auto">
                <table class="w-full text-sm border border-dashed">
                    <thead class="bg-gray-50/50 uppercase">
                        <tr class="tracking-wider">
                            <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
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
                                    {{ ($subscriptions->currentPage() - 1) * $subscriptions->perPage() + $index + 1 }}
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
                                <td colspan="7"
                                    class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                    No subscriptions yet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if ($subscriptions->hasPages())
                    <div class="mt-4">
                        {{ $subscriptions->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 justify-center">
            <!-- Email Button -->
            <a href="mailto:{{ $user->email }}" class="btn-primary px-5 py-2.5 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                </svg>
                Send Email
            </a>

            <!-- Call Button (if phone exists) -->
            @if ($user->phone)
                <a href="tel:{{ $user->phone }}" class="btn-primary px-5 py-2.5 inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                        </path>
                    </svg>
                    Call User
                </a>
            @endif
        </div>
    </div>
</section>
