<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Coupon;

new class extends Component {
    use WithPagination;

    public string $type = 'coupon';

    public function with(): array
    {
        $query = Coupon::query()->orderBy('created_at', 'desc');

        return [
            'coupons' => $query->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $coupon = Coupon::find($id);

            if (!$coupon) {
                session()->flash('error', ucfirst($this->type) . ' not found.');
                return;
            }

            $coupon->delete();

            session()->flash('success', ucfirst($this->type) . ' deleted successfully.');

            // Redirect to refresh list and reset pagination
            redirect()->route('site.coupons.index');
        } catch (\Throwable $e) {
            \Log::error('Error deleting coupon', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the ' . $this->type . '. Please try again.');
        }
    }
}; ?>

<section>
    {{-- Flash Messages --}}
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-bg-primary p-5 custom-scroll overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('admin.coupons.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Coupon
            </a>
        </div>

        {{-- Coupon Table --}}
        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Code</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Discount</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Min Purchase</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Limit</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Used Count</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Expires At</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $index => $coupon)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($coupons->currentPage() - 1) * $coupons->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 text-left border border-dashed font-mono">
                                {{ $coupon->code }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                @if ($coupon->type === 'percentage')
                                    {{ $coupon->value }}%
                                @else
                                    ৳ {{ number_format($coupon->value, 2) }}
                                @endif
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $coupon->min_purchase ? '৳' . number_format($coupon->min_purchase, 2) : '-' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $coupon->usage_limit ?? '-' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $coupon->used_count }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed whitespace-nowrap">
                                {{ $coupon->expires_at?->format('Y-m-d | H:i') ?? '-' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed whitespace-nowrap">
                                {{ $coupon->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 text-left border border-dashed">
                                <x-common.status-pill :variant="strtolower($coupon->status)" :text="strtolower($coupon->status)" />
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>

                                    <button wire:click.prevent="delete({{ $coupon->id }})"
                                        onclick="confirm('Are you sure you want to delete this coupon?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11"
                                class="py-10 px-5 text-center italic border-0.5 border-dashed opacity-75">
                                No coupons found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $coupons->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        @for ($k = 0; $k < 11; $k++)
                            <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 11; $j++)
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
