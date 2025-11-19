<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\ProductBrand;

new class extends Component {
    use WithPagination;

    public function with(): array
    {
        return [
            'brands' => ProductBrand::ordered()->latest()->paginate(10),
        ];
    }

    public function delete(int $id): void
    {
        $brand = ProductBrand::findOrFail($id);

        if ($brand->logo && Storage::exists($brand->logo)) {
            Storage::delete($brand->logo);
        }

        $brand->delete();

        session()->flash('success', 'Brand deleted successfully.');
        redirect()->route('admin.brands.index');
    }
};
?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-bg-primary p-5 custom-scroll overflow-x-auto">
        <div class="flex-end mb-5">
            <a href="{{ route('admin.brands.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Brand
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="py-6 px-5 border border-dashed text-center">#</th>
                        <th class="py-6 px-5 border border-dashed text-left">Logo</th>
                        <th class="py-6 px-5 border border-dashed text-left">Name</th>
                        <th class="py-6 px-5 border border-dashed text-left">Website</th>
                        <th class="py-6 px-5 border border-dashed text-left">Order</th>
                        <th class="py-6 px-5 border border-dashed text-center">Status</th>
                        <th class="py-6 px-5 border border-dashed text-center">Updated</th>
                        <th class="py-6 px-5 border border-dashed text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($brands as $index => $brand)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($brands->currentPage() - 1) * $brands->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                @if ($brand->logo)
                                    <img src="{{ Storage::url($brand->logo) }}" alt="Logo"
                                        class="w-10 h-10 object-cover rounded" />
                                @else
                                    <span class="text-xs italic opacity-75">No logo</span>
                                @endif
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ Str::limit($brand->name, 25) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-mono lowercase text-xs">
                                /{{ Str::limit(ltrim($brand->slug, '/'), 35) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-mono lowercase text-xs">
                                {{ $brand->sort_order }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed text-sm capitalize">
                                <x-common.status-pill :variant="strtolower($brand->status)" :text="strtolower($brand->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $brand->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.brands.edit', $brand->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border border-dashed border-green-600 rounded-xs transition-colors"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>
                                    <button wire:click="delete({{ $brand->id }})"
                                        onclick="confirm('Are you sure you want to delete this brand?') || event.stopImmediatePropagation()"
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
                                No brands found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $brands->links('pagination::tailwind') }}
            </div>
        </div>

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
