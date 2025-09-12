<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithPagination;

    public string $type = 'hero';

    public function with(): array
    {
        $query = Banner::query()->orderBy('sort_order');

        return [
            'banners' => $query->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $banner = Banner::find($id);

            if (!$banner) {
                session()->flash('error', ucfirst($this->type) . ' not found.');
                return;
            }

            // Delete local image if exists
            if ($banner->bg_image && Storage::disk('public')->exists($banner->bg_image)) {
                Storage::disk('public')->delete($banner->bg_image);
            }

            $banner->delete();

            redirect()->route('site.banners.index');

            session()->flash('success', ucfirst($this->type) . ' deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting banner', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the ' . $this->type . '. Please try again.');
        }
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

    <div class="bg-light p-5 custom-scroll overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('site.banners.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New {{ ucfirst(str_replace('_', ' ', $type)) }}
            </a>
        </div>

        {{-- Banner Table --}}
        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Image</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Order</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Type</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $index => $banner)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($banners->currentPage() - 1) * $banners->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                @if ($banner->bg_image)
                                    <img src="{{ Storage::url($banner->bg_image) }}" alt="Banner image"
                                        class="h-10 w-16 object-cover mx-auto rounded-xs">
                                @else
                                    <span class="text-xs">No image</span>
                                @endif
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $banner->sort_order }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $banner->type }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                <x-common.status-pill :variant="strtolower($banner->status)" :text="strtolower($banner->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $banner->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('site.banners.edit', $banner->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>

                                    <button wire:click.prevent="delete({{ $banner->id }})"
                                        onclick="confirm('Are you sure you want to delete this {{ $type }}?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="py-10 px-5 text-center italic border-0.5 border-dashed opacity-75">
                                No {{ str_replace('_', ' ', $type) }}s found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $banners->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        @for ($k = 0; $k < 6; $k++)
                            <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 6; $j++)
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
