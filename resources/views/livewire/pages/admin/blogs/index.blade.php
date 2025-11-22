{{-- resources/views/livewire/pages/admin/blogs/index.blade.php --}}

<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Blog;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            'blogs' => Blog::latest()->paginate(10),
        ];
    }

    public function delete($id): void
    {
        try {
            $blog = Blog::find($id);

            if (!$blog) {
                session()->flash('error', 'Blog post not found.');
                return;
            }

            $blog->delete();

            // Redirect to the index page to show the updated list
            redirect()->route('admin.blogs.index');
            session()->flash('success', 'Blog post deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting blog post', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the blog post. Please try again.');
        }
    }
}; ?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-bg-primary p-5 overflow-x-auto">
        <div class="flex items-center justify-start md:justify-end mb-5">
            <a href="{{ route('admin.blogs.create') }}" class="btn-primary px-5 py-2 text-sm">
                Add New Blog
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Title</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Views</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Created</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $index => $blog)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($blogs->currentPage() - 1) * $blogs->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                <div class="flex items-center gap-1.5">
                                    <img src="{{ Storage::url($blog->featured_image) }}" alt="Current Featured Image"
                                        loading="lazy" class="w-12 h-auto" />
                                    {{ Str::limit($blog->title, 35) }}
                                </div>
                            </td>
                            <td class="px-5 py-2.5 border border-dashed  text-xs">
                                {{ $blog->view_count ?? '0' }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <x-common.status-pill :variant="strtolower($blog->status)" :text="strtolower($blog->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $blog->created_at->format('M j, Y') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    {{-- View button --}}
                                    <a href="{{ route('admin.blogs.show', $blog->id) }}"
                                        class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                        title="View">
                                        <x-icons.eye class="size-4" />
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </a>
                                    {{-- Delete --}}
                                    <button wire:click.prevent="delete({{ $blog->id }})"
                                        onclick="confirm('Are you sure you want to delete this blog post?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            {{-- The colspan is now 6 to match the number of headers --}}
                            <td colspan="6" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No blog posts found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $blogs->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <table class="w-full text-sm border border-dashed animate-pulse">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        {{-- The skeleton header now has 6 columns --}}
                        @for ($k = 0; $k < 6; $k++)
                            <th class="py-6 px-5 border border-dashed font-semibold text-center">---</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 10; $i++)
                        <tr>
                            {{-- The skeleton body also has 6 columns --}}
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
