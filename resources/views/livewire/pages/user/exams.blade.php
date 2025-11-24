<?php

use Livewire\Volt\Component;
use App\Models\Subscription;
use Illuminate\Support\Str;

new class extends Component {
    /**
     * The data used to render the component.
     *
     * @return array
     */
    public function with(): array
    {
        $userId = auth()->id();

        // If the user is not logged in, return an empty collection.
        if (!$userId) {
            return ['subscriptions' => collect([])];
        }

        // Get all active subscriptions for the user and eager load the related package.
        $subscriptions = Subscription::where('user_id', $userId)
            ->with('package') // Eager load the package to avoid N+1 queries
            ->latest()
            ->get();

        return [
            'subscriptions' => $subscriptions,
        ];
    }
};
?>

<section>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($subscriptions as $subscription)
            @if ($subscription->package)
                <!-- Safeguard in case package is deleted but subscription remains -->
                <a href="{{ route('user.dashboard.exams.show', $subscription->package->slug) }}"
                    class="group block p-5 bg-background border-0.25 shadow-3d transition-all duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="h6 font-semibold group-hover:text-primary transition-all">
                                {{ $subscription->package->name }}
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 line-clamp-2">
                                {{ Str::limit(strip_tags($subscription->package->description), 120) }}
                            </p>
                        </div>
                    </div>
                </a>
            @endif
        @empty
            <div class="col-span-full">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No active exams</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by purchasing an exam package.</p>
                    <div class="mt-6">
                        {{-- <a href="{{ route('s.index') }}" class="btn-primary">
                            Browse Packages
                        </a> --}}
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
