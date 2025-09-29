<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Page;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'pages' => Page::orderBy('created_at', 'desc')->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $page = Page::find($id);

            if (!$page) {
                session()->flash('error', 'Page not found.');
                return;
            }

            $page->delete();

            redirect()->route('site.pages.index');

            session()->flash('success', 'Page deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting page', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the page. Please try again.');
        }
    }
}; ?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-light p-5 mx-0.5 custom-scroll overflow-x-auto">

        <div class="flex items-center justify-start md:justify-end mb-5">
            <a href="{{ route('site.pages.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Page
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Name</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Slug</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $index => $page)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($pages->currentPage() - 1) * $pages->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ Str::limit($page->name, 40) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-mono lowercase text-xs">
                                /{{ ltrim($page->slug, '/') }}
                            </td>

                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $page->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('page.show', $page->slug) }}"
                                        class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                        title="Show">
                                        <x-icons.eye class="size-3.5" />
                                    </a>
                                    <a href="{{ route('site.pages.edit', $page->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-3.5" />
                                    </a>
                                    @php
                                        $protected = ['', '/', 'about-us', 'privacy-policy', 'terms-and-conditions'];
                                    @endphp

                                    @if (!in_array(trim($page->slug, '/'), $protected))
                                        <button wire:click.prevent="delete({{ $page->id }})"
                                            onclick="confirm('Are you sure you want to delete this page?') || event.stopImmediatePropagation()"
                                            class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                            title="Delete">
                                            <x-icons.trash class="size-3.5" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="py-10 px-5 text-center italic border-0.5 border-dashed opacity-75">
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
                            <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            @for ($j = 0; $j < 5; $j++)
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
