<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Question;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function with(): array
    {
        return [
            // Eager load the package to avoid N+1 queries
            'questions' => Question::with('package')->latest()->paginate(10),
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
};
?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <div class="bg-background p-5 custom-scroll overflow-x-auto">

        <div class="flex-end mb-5">
            <a href="{{ route('admin.questions.create') }}" class="btn-primary px-4 py-2 text-sm">
                Add New Question
            </a>
        </div>

        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">#</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Title</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Package</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Type</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Difficulty</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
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
                                {{ $question->title ? Str::limit($question->title, 25) : Str::limit($question->question_text, 25) }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                {{ $question->package->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed ">
                                <span class="w-full px-2.5 py-1 text-xs rounded-sm bg-blue-100 text-blue-800">
                                    {{ ucfirst($question->type) }}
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
                                {{ $question->updated_at->format('Y-m-d | H:i') }}
                            </td>
                            <td class="px-5 py-2.5 border border-dashed">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.questions.edit', $question->id) }}"
                                        class="p-1.5 bg-green-100 text-green-600 hover:bg-green-50 border-0.25 border-dashed border-green-600 rounded-xs transition-colors duration-200"
                                        title="Edit">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <button wire:click.prevent="delete({{ $question->id }})"
                                        onclick="confirm('Are you sure you want to delete this Question?') || event.stopImmediatePropagation()"
                                        class="p-1.5 bg-red-100 text-red-600 hover:bg-red-50 border-0.25 border-dashed border-red-600 rounded-xs transition-colors duration-200"
                                        title="Delete">
                                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                No Questions found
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
