<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Subscription;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            // Eager load the user and package to avoid N+1 queries
            'subscriptions' => Subscription::with('user', 'package')->latest()->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $subscription = Subscription::find($id);

            if (!$subscription) {
                session()->flash('error', 'Subscription not found.');
                return;
            }

            $subscription->delete(); // This will perform a soft delete if your model uses SoftDeletes

            redirect()->route('admin.subscriptions.index');
            session()->flash('success', 'Subscription deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting Subscription', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the Subscription. Please try again.');
        }
    }
};
?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-background p-5 custom-scroll overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('admin.subscriptions.create') }}" class="btn-primary px-5 py-2.5 text-sm">
                Add New Subscription
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">User</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Package</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Price</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $index => $subscription)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($subscriptions->currentPage() - 1) * $subscriptions->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ Str::limit($subscription->user->name ?? 'N/A', 25) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $subscription->package->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed ">
                                {{ $site_setting->currency_symbol }}{{ number_format($subscription->price, 2) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($subscription->status)" :text="strtolower($subscription->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $subscription->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.subscriptions.show', $subscription->id) }}"
                                        class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                        title="View">
                                        <x-icons.eye class="size-4" />
                                    </a>
                                    <a href="{{ route('admin.subscriptions.edit', $subscription->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button wire:click.prevent="delete({{ $subscription->id }})"
                                        onclick="confirm('Are you sure you want to delete this Subscription?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No Subscriptions found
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
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="7" />
        </div>
    </div>
</section>
