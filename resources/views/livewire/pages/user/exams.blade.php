<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Subscription;
use Illuminate\Support\Str;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        $userId = auth()->id();

        if (!$userId) {
            return [
                'subscriptions' => collect([]),
            ];
        }

        return [
            'subscriptions' => Subscription::where('user_id', $userId)->with('package')->latest()->paginate(9),
        ];
    }
}; ?>

<section>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" wire:loading.remove>
        @forelse ($subscriptions as $subscription)
            @if ($subscription->package)
                <a href="{{ route('user.dashboard.exams-overview', $subscription->package->slug) }}"
                    class="group block p-5 md:p-8 bg-background border-0.25 shadow-3d transition-all duration-300">

                    <h3 class="h6 font-semibold group-hover:text-primary transition-all">
                        {{ $subscription->package->name }}
                    </h3>

                    <p class="mt-2.5 md:text-lg">
                        {{ $subscription->package->description }}
                    </p>

                </a>
            @endif
        @empty
            <div class="col-span-full">
                <div class="text-center py-12 opacity-75">
                    <h3 class="h5 font-medium">No active exams</h3>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-5">
        {{ $subscriptions->links('pagination::tailwind') }}
    </div>

</section>
