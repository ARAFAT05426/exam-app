<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\ExamAttempt;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    /**
     * Fetch exam attempts ONLY for the currently authenticated user.
     */
    public function with(): array
    {
        $userId = auth()->id();

        // If the user is not logged in, return an empty collection.
        if (!$userId) {
            return [
                'attempts' => collect([]), // CHANGE: Variable name for clarity
            ];
        }

        return [
            // CHANGE: Query only for the logged-in user's exam attempts.
            // We eager load the 'package' relationship to get the exam name.
            'attempts' => ExamAttempt::where('user_id', $userId)
                ->with('package')
                ->latest('created_at') // Show the most recent attempts first
                ->paginate(10),
        ];
    }
};
?>

<section>
    <div class="p-5 md:p-8 bg-background space-y-5 shadow-3d custom-scroll overflow-x-auto">

        {{-- The User's Exam Results Table --}}
        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        {{-- CHANGE: Columns updated to reflect exam data --}}
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Package</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Score</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Result</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Completed On</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $attempt)
                        <tr class="hover:bg-muted/75">
                            <td class="px-5 py-2.5 border border-dashed font-medium">
                                {{ $attempt->package?->name ?? 'Package Not Found' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{ $attempt->percentage ?? 'N/A' }}%
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                {{-- CHANGE: Conditional logic for Passed/Failed --}}
                                @if ($attempt->passed === true)
                                    <span class="text-green-600">Passed</span>
                                @elseif($attempt->passed === false)
                                    <span class="text-red-600">Failed</span>
                                @else
                                    <span class="text-gray-600">N/A</span>
                                @endif
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                                <x-common.status-pill :variant="strtolower($attempt->status)" :text="strtolower($attempt->status)" />
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                {{-- CHANGE: Display completed_at date --}}
                                {{ $attempt->completed_at?->format('M j, Y') ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-2.5 text-center border border-dashed">
                                <div class="flex-center">
                                    {{-- CHANGE: Link to the results details page --}}
                                    <a href="{{ route('user.dashboard.results.show', $attempt->id) }}"
                                        class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                        title="View">
                                        <x-icons.eye class="size-4" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            {{-- CHANGE: Updated colspan to match the new number of columns (6) --}}
                            <td colspan="6" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                                You haven't attempted any exams yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $attempts->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Loading State --}}
        {{-- CHANGE: Updated skeleton cols to match the new number of columns (6) --}}
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="6" />
        </div>
    </div>
</section>
