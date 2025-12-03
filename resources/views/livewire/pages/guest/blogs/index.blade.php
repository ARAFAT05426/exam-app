{{-- resources/views/livewire/pages/guest/blogs/index.blade.php --}}

<?php

use App\Models\Blog;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public string $sort = 'latest';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        // Start with the base query using the 'active' scope
        $query = Blog::active();

        // Apply the search functionality
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('excerpt', 'like', '%' . $this->search . '%')
                    ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        // Apply sorting using the new 'applySorting' scope from the model
        $query->applySorting($this->sort);

        return [
            'blogs' => $query->paginate(6),
            'total' => Blog::active()->count(),
        ];
    }
}; ?>
<section>
    {{-- Filters & Search Section --}}
    <section class="py-5 border-b-0.25 z-1">
        <div class="container">
            <div class="flex flex-col md:flex-row gap-3.5 items-center justify-center md:justify-between">
                {{-- Search Bar --}}
                <div class="w-full md:w-2/5">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search blog posts..."
                            class="bg-transparent w-full px-5 py-3 pl-10 text-sm border-0.25 border-border border-opacity-50 rounded-xs outline-none focus:ring-0 transition-all">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 size-5 opacity-75" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                {{-- Sort & Results Info --}}
                <div class="flex-center gap-3.5 w-full md:w-auto">
                    <div class="flex items-center gap-1.5 opacity-75">
                        <span class="font-medium">{{ $total }}</span>
                        <span>{{ $total === 1 ? 'Post' : 'Posts' }}</span>
                    </div>

                    <select wire:model.live="sort"
                        class="bg-transparent px-5 py-1.5 text-sm border-0.25 outline-none focus:ring-0 cursor-pointer">
                        <option value="latest">Latest</option>
                        <option value="popular">Most Popular</option>
                        <option value="title">Title (A-Z)</option>
                        <option value="oldest">Oldest</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    {{-- Blog Grid Section --}}
    <section class="py-8 sm:py-10 md:py-12">
        <div class="container">
            @if ($blogs->isEmpty())
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto des mb-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                        </path>
                    </svg>
                    <h3 class="mb-2.5 h5 font-medium">No blog posts found</h3>
                    <p class="des italic">Try adjusting your search or filters</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($blogs as $blog)
                        <livewire:cards.blog :blog="$blog" wire:key="blog-{{ $blog->id }}" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $blogs->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    </section>
</section>
