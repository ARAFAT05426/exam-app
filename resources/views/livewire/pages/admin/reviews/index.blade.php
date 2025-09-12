<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Review;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'reviews' => Review::latest()->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $review = Review::find($id);

            if (!$review) {
                session()->flash('error', 'Review not found.');
                return;
            }

            $review->delete();

            session()->flash('success', 'Review deleted successfully.');
            redirect()->route('admin.reviews.index');
        } catch (\Throwable $e) {
            \Log::error('Error deleting review', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the review. Please try again.');
        }
    }
}; ?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-light p-5 custom-scroll overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('admin.reviews.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Review
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">User</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Product</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Rating</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Comment</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $index => $review)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($reviews->currentPage() - 1) * $reviews->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{-- Show user name if registered, else show first + last name --}}
                                {{ $review->user->name ?? (trim($review->first_name . ' ' . $review->last_name) ?? 'Guest') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ $review->product->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-mono">
                                {{ $review->rating }}/5
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($review->status)" :text="strtolower($review->status)" />
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ Str::limit($review->comment, 25) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.reviews.edit', $review->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>
                                    <button wire:click.prevent="delete({{ $review->id }})"
                                        onclick="confirm('Are you sure you want to delete this review?') || event.stopImmediatePropagation()"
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
                                No reviews found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $reviews->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        @for ($k = 0; $k < 7; $k++)
                            <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 7; $j++)
                                <td class="px-5 py-2.5 text-center border border-dashed">
                                    <div class="h-5 bg-gray-200 rounded w-full mx-auto"></div>
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>
