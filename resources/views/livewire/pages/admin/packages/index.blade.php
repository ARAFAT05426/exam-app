<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Package;
use App\Models\Category; // Make sure to import the Category model

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public ?int $category_id = null; // Add category filter property

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryId(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        // Start with the base query
        $query = Package::with('category');

        // Apply search functionality
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Apply category filter
        if ($this->category_id) {
            $query->where('category_id', $this->category_id);
        }

        // Default ordering - you can change this to whatever makes sense
        $query->orderBy('order', 'asc')->latest();

        return [
            'packages' => $query->paginate(10),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ];
    }

    public function delete($id): void
    {
        try {
            $package = Package::find($id);

            if (!$package) {
                session()->flash('error', 'Package not found.');
                return;
            }

            $package->delete(); // This will perform a soft delete

            redirect()->route('admin.packages.index');
            session()->flash('success', 'Package deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting Package', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the Package. Please try again.');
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

        <div class="mb-5 grid grid-cols-1 md:grid-cols-2 items-center gap-2.5">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-1.5">
                {{-- Search Bar --}}
                <div class="relative lg:col-span-2">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search packages..."
                        class="bg-transparent w-full px-5 py-3 pl-10 text-sm border-0.25 border-border border-opacity-50 rounded-xs outline-none focus:ring-0 transition-all">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 size-5 opacity-75" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                {{-- Category Filter --}}
                <select wire:model.live="category_id"
                    class="bg-transparent px-5 py-1.5 text-sm border-0.25 outline-none focus:ring-0 cursor-pointer">
                    <option value="">All Levels</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>

            </div>
            <div class="w-full flex justify-end">
                <a href="{{ route('admin.packages.create') }}"
                    class="w-full md:w-auto btn-primary px-5 py-2.5 text-center text-sm">
                    Add New Package
                </a>
            </div>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Name</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Levels</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Price</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Order</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $index => $package)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($packages->currentPage() - 1) * $packages->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ Str::limit($package->name, 25) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $package->category->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed ">
                                {{ $site_setting->currency_symbol }}{{ number_format($package->price, 2) }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($package->status)" :text="strtolower($package->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $package->order }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $package->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.packages.edit', $package->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>
                                    <button wire:click.prevent="delete({{ $package->id }})"
                                        onclick="confirm('Are you sure you want to delete this Package?') || event.stopImmediatePropagation()"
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
                                No Packages found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $packages->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="7" />
        </div>
    </div>
</section>
