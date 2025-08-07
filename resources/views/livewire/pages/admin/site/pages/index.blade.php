<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'pages' => Page::orderBy('created_at', 'desc')->paginate(10),
        ];
    }
}; ?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-light p-5 overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('site.pages.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Page
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 p-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-left">Name</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-left">Slug</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 p-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $index => $page)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2 text-center border border-dashed">
                                {{ ($pages->currentPage() - 1) * $pages->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2 border border-dashed font-medium">
                                {{ Str::limit($page->name, 40) }}
                            </td>
                            <td class="px-5 py-2 border border-dashed font-mono lowercase text-xs">
                                /{{ ltrim($page->slug, '/') }}
                            </td>


                            <td class="px-5 py-2 text-center border border-dashed">
                                {{ $page->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('site.pages.edit', $page->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-2 text-center border border-dashed">
                                No pages found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $pages->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        @for ($k = 0; $k < 5; $k++)
                            <th class="px-5 py-4 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 5; $j++)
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
