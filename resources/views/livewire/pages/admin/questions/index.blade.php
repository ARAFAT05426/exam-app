<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Question;
use App\Models\Package;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public ?int $package_id = null;
    public ?Package $package = null;
    public bool $package_filter = false;

    public function mount(?Package $package = null, bool $package_filter = false): void
    {
        $this->package = $package;
        $this->package_filter = $package_filter;

        // If a package is passed, set the package_id to filter by that package
        if ($package) {
            $this->package_id = $package->id;
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPackageId(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        // Start with the base query
        $query = Question::with('package');

        // Apply search functionality
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('question_text', 'like', '%' . $this->search . '%')
                    ->orWhere('context', 'like', '%' . $this->search . '%')
                    ->orWhere('instructions', 'like', '%' . $this->search . '%');
            });
        }

        // Apply package filter
        if ($this->package_id) {
            $query->where('package_id', $this->package_id);
        }

        // Default ordering - order by package and then by order within package
        $query->orderBy('package_id')->orderBy('order', 'asc')->latest();

        return [
            'questions' => $query->paginate(10),
            'packages' => Package::orderBy('name')->get(['id', 'name']),
        ];
    }

    public function delete($id): void
    {
        try {
            $question = Question::find($id);

            if (!$question) {
                session()->flash('error', 'Question not found.');
                return;
            }

            $question->delete();

            redirect()->route('admin.questions.index');
            session()->flash('success', 'Question deleted successfully.');
        } catch (\Throwable $e) {
            \Log::error('Error deleting Question', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            session()->flash('error', 'Something went wrong while deleting the Question. Please try again.');
        }
    }

    // Method to set redirect URL and navigate to create question
    public function createQuestion()
    {
        // Store the current URL in session
        session(['question_redirect_url' => url()->current()]);

        // If package_filter is false, we're in a package-specific view
        // so we should pass the package_id to the create form
        if (!$this->package_filter && $this->package_id) {
            return redirect()->route('admin.questions.create', ['package_id' => $this->package_id]);
        }

        return redirect()->route('admin.questions.create');
    }

    // Method to set redirect URL and navigate to edit question
    public function editQuestion($id)
    {
        // Store the current URL in session
        session(['question_redirect_url' => url()->current()]);

        return redirect()->route('admin.questions.edit', $id);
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
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search questions..."
                        class="bg-transparent w-full px-5 py-3 pl-10 text-sm border-0.25 border-border border-opacity-50 rounded-xs outline-none focus:ring-0 transition-all">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 size-5 opacity-75" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                {{-- Package Filter - Show based on the new package_filter prop --}}
                @if ($package_filter)
                    <select wire:model.live="package_id"
                        class="bg-transparent px-5 py-1.5 text-sm border-0.25 outline-none focus:ring-0 cursor-pointer">
                        <option value="">All Packages</option>
                        @foreach ($packages as $pkg)
                            <option value="{{ $pkg->id }}" {{ $pkg->id == $package_id ? 'selected' : '' }}>
                                {{ $pkg->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="w-full flex justify-end">
                {{-- Use the createQuestion method instead of direct link --}}
                <button wire:click="createQuestion"
                    class="w-full md:w-auto btn-primary px-5 py-2.5 text-center text-sm">
                    Add New Question
                </button>
            </div>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Question</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Package</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Type</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Difficulty</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Order</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Last Updated</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($questions as $index => $question)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ ($questions->currentPage() - 1) * $questions->perPage() + $index + 1 }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ Str::limit($question->question_text, 50) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $question->package->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed ">
                                <span class="w-full px-2.5 py-1 text-xs rounded-sm bg-blue-100 text-blue-800">
                                    {{ ucfirst(str_replace('_', ' ', $question->type)) }}
                                </span>
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed ">
                                @if ($question->difficulty === 'easy')
                                    <span class="w-full px-2.5 py-1 text-xs rounded-sm bg-green-100 text-green-800">
                                        Easy
                                    </span>
                                @elseif($question->difficulty === 'medium')
                                    <span class="w-full px-2.5 py-1 text-xs rounded-sm bg-yellow-100 text-yellow-800">
                                        Medium
                                    </span>
                                @elseif($question->difficulty === 'hard')
                                    <span class="w-full px-2.5 py-1 text-xs rounded-sm bg-red-100 text-red-800">
                                        Hard
                                    </span>
                                @else
                                    <span class="w-full px-2.5 py-1 text-xs rounded-sm bg-gray-100 text-gray-800">
                                        {{ ucfirst($question->difficulty) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($question->status)" :text="strtolower($question->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $question->order }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $question->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    {{-- Use the editQuestion method instead of direct link --}}
                                    <button wire:click="editQuestion({{ $question->id }})"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <x-icons.edit class="size-4" />
                                    </button>
                                    <button wire:click.prevent="delete({{ $question->id }})"
                                        onclick="confirm('Are you sure you want to delete this Question?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <x-icons.trash class="size-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No Questions found
                                @if ($package)
                                    for package: {{ $package->name }}
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $questions->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="8" />
        </div>
    </div>
</section>
