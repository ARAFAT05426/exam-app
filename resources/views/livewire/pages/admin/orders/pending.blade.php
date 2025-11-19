<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Order;

new class extends Component {
    use WithPagination;

    public function with(): array
    {
        return [
            'orders' => Order::where('status', 'pending')->latest()->paginate(10),
        ];
    }

    public function delete(int $id): void
    {
        $order = Order::findOrFail($id);
        $order->delete();

        session()->flash('success', 'Order deleted successfully.');
        redirect()->route('admin.orders.index');
    }
};

?>

<section>
    {{-- Flash Messages --}}
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-bg-primary p-5 custom-scroll overflow-x-auto">

        <div class="flex-end mb-5">
            {{-- <a href="{{ route('admin.orders.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Order
            </a> --}}
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="py-6 px-5 border border-dashed text-center">#</th>
                        <th class="py-6 px-5 border border-dashed text-left">Order No</th>
                        <th class="py-6 px-5 border border-dashed text-left">Customer</th>
                        <th class="py-6 px-5 border border-dashed text-left">Total</th>
                        <th class="py-6 px-5 border border-dashed text-center">Method</th>
                        <th class="py-6 px-5 border border-dashed text-center">Status</th>
                        <th class="py-6 px-5 border border-dashed text-center">Date</th>
                        <th class="py-6 px-5 border border-dashed text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $index => $order)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-3.5 text-center border border-dashed">
                                {{ ($orders->currentPage() - 1) * $orders->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-3.5 border border-dashed font-mono">
                                #{{ $order->id }}
                            </td>
                            <td class="px-5 py-3.5 border border-dashed">
                                @if ($order->user && $order->user->name)
                                    {{ $order->user->name }}
                                @else
                                    Guest
                                @endif
                            </td>
                            <td class="px-5 py-3.5 border border-dashed">
                                ৳{{ number_format($order->total, 2) }}
                            </td>
                            <td class="px-5 py-3.5 border border-dashed text-center">
                                @if ($order->payment_method)
                                    {{ ucfirst($order->payment_method) }}
                                @endif
                            </td>
                            <td class="px-5 py-3.5 border border-dashed text-center">
                                <x-common.status-pill :variant="strtolower($order->status)" :text="$order->status" />
                            </td>
                            <td class="px-5 py-3.5 text-center border border-dashed">
                                {{ $order->created_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-3.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.orders.edit', $order->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border border-dashed border-green-600 rounded-xs transition-colors"
                                        title="View">
                                        <x-icons.edit class="size-4" />
                                    </a>
                                    <button wire:click="delete({{ $order->id }})"
                                        onclick="confirm('Are you sure you want to delete this order?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border border-dashed border-red-600 rounded-xs transition-colors"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8"
                                class="py-10 px-5 text-center italic border-0.5 border-dashed opacity-75">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $orders->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading Skeleton --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead>
                    <tr>
                        @for ($i = 0; $i < 7; $i++)
                            <th class="py-6 px-5 border border-dashed text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 7; $j++)
                                <td class="px-5 py-3.5 text-center border border-dashed">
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
