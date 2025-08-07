<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\ProductCategory;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'categories' => ProductCategory::with('parent')->orderBy('created_at', 'desc')->paginate(10),
        ];
    }
};
?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-light p-5 overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('admin.categories.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Category
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 p-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-left">Image</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-left">Name</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-left">Slug</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-left">Status</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2 text-center border border-dashed">
                                {{ ($categories->currentPage() - 1) * $categories->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2 border border-dashed">
                                @if ($category->image)
                                    <img src="{{ Storage::url($category->image) }}" alt="Image"
                                        class="w-10 h-10 object-cover rounded" />
                                @else
                                    <span class="text-gray-400 text-xs italic">No image</span>
                                @endif
                            </td>
                            <td class="px-5 py-2 border border-dashed font-medium">
                                {{ Str::limit($category->name, 25) }}
                            </td>
                            <td class="px-5 py-2 border border-dashed font-mono lowercase text-xs">
                                /{{ Str::limit(ltrim($category->slug, '/'), 35) }}
                            </td>

                            <td class="px-5 py-2 border border-dashed text-sm capitalize">
                                <x-common.status-pill :variant="strtolower($category->status)" :text="strtolower($category->status)" />
                            </td>
                            <td class="px-5 py-2 text-center border border-dashed">
                                {{ $category->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>

                                    <button
                                        onclick="confirm('Are you sure you want to delete this slide?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-2 text-center border border-dashed">
                                No product categories found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $categories->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading Skeleton --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        @for ($k = 0; $k < 7; $k++)
                            <th class="px-5 py-4 border border-dashed font-semibold text-center">---</th>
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
