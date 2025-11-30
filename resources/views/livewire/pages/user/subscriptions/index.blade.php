<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Subscription;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    /**
     * Fetch subscriptions ONLY for the currently authenticated user.
     */
    public function with(): array
    {
        $userId = auth()->id();

        // If the user is not logged in, return an empty collection.
        if (!$userId) {
            return [
                'subscriptions' => collect([]),
            ];
        }

        return [
            // CHANGE: Query only for the logged-in user's subscriptions.
            // We only need to eager load the 'package' relationship.
            'subscriptions' => Subscription::where('user_id', $userId)->with('package')->latest('created_at')->paginate(10),
        ];
    }
};
?>


<section>
    <div class="p-5 md:p-8 bg-background space-y-5 shadow-3d custom-scroll overflow-x-auto">

        {{-- The User's Subscription Table --}}
        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        {{-- REMOVED: '#' and 'User' columns as they are not needed for a personal view --}}
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Package</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Price</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Billing</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Purchased On</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $subscription)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ $subscription->package?->name ?? 'Package Not Found' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ number_format($subscription->price, 2) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed capitalize">
                                {{ str_replace('_', ' ', $subscription->billing_interval) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($subscription->status)" :text="strtolower($subscription->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $subscription->created_at->format('M j, Y') }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                <div class="flex-center">
                                    <a href="{{ route('user.dashboard.subscriptions.show', $subscription->id) }}"
                                        class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                        title="View">
                                        <x-icons.eye class="size-4" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            {{-- CHANGE: Updated colspan to match the new number of columns (5) --}}
                            <td colspan="5" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                You haven't subscribed to any packages yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $subscriptions->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        {{-- CHANGE: Updated skeleton cols to match the new number of columns (5) --}}
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="5" />
        </div>
    </div>
</section>
