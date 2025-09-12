<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Product;

new class extends Component {
    use WithPagination;

    public function with(): array
    {
        return [
            'products' => Product::with(['category', 'brand'])
                ->latest()
                ->paginate(10),
        ];
    }

    public function delete(int $id): void
    {
        $product = Product::findOrFail($id);

        // Delete main image if exists
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        // Delete gallery images if exists
        if (is_array($product->gallery_images) || is_object($product->gallery_images)) {
            foreach ($product->gallery_images as $galleryImage) {
                if ($galleryImage && Storage::disk('public')->exists($galleryImage)) {
                    Storage::disk('public')->delete($galleryImage);
                }
            }
        }

        $product->delete();

        session()->flash('success', 'Product deleted successfully.');
        redirect()->route('admin.products.index');
    }
};
?>


<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-light p-5 custom-scroll overflow-x-auto">
        <div class="flex-end mb-5">
            <a href="{{ route('admin.products.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Product
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Name</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Category</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Brand</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Price</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Stock</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                <div class="flex items-center gap-3">
                                    @if ($product->image)
                                        <img src="{{ Storage::url($product->image) }}" alt="image"
                                            class="size-10 object-cover rounded" />
                                    @else
                                        <span class="text-xs italic opacity-75">No image</span>
                                    @endif
                                    <span class="capitalize">{{ Str::limit($product->name, 25) }}</span>
                                </div>
                            </td>

                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $product->category->name ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $product->brand->name ?? '—' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                ৳ {{ number_format($product->price, 2) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $product->stock }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed text-sm capitalize">
                                <x-common.status-pill :variant="strtolower($product->status)" :text="strtolower($product->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $product->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>
                                    <button wire:click="delete({{ $product->id }})"
                                        onclick="confirm('Are you sure you want to delete this product?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9"
                                class="py-10 px-5 text-center italic border-0.5 border-dashed opacity-75">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $products->links('pagination::tailwind') }}
            </div>
        </div>

        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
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
