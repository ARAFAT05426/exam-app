<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\ExamAttempt;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    /**
     * Haal examengemiddelden op voor de momenteel ingelogde gebruiker.
     */
    public function with(): array
    {
        $userId = auth()->id();

        // Als de gebruiker niet is ingelogd, retourneer lege collectie
        if (!$userId) {
            return [
                'attempts' => collect([]),
            ];
        }

        return [
            // Alleen examengemiddelden van de ingelogde gebruiker
            // Eager load de 'package' relatie om de examnaam te krijgen
            'attempts' => ExamAttempt::where('user_id', $userId)
                ->with('package')
                ->latest('created_at')
                ->paginate(10),
        ];
    }
};
?>

<section>
    <div class="p-5 md:p-8 bg-background space-y-5 shadow-3d custom-scroll overflow-x-auto">

        {{-- Examenuitslagen tabel --}}
        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Pakket</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Cijfer</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Resultaat</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Voltooid op</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">inzien</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $attempt)
                    <tr class="hover:bg-muted/75">
                        <td class="px-5 py-2.5 border border-dashed font-medium">
                            {{ $attempt->package?->name ?? 'Pakket niet gevonden' }}
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed">
                            @php
                            $grade = $attempt->percentage !== null
                            ? number_format((($attempt->percentage / 100) * 9) + 1, 1, ',', '')
                            : null;
                            @endphp

                            {{ $grade ?? 'N/B' }}
                        </td>

                        <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                            @if ($attempt->passed === true)
                            <span class="text-green-600">Geslaagd</span>
                            @elseif($attempt->passed === false)
                            <span class="text-red-600">Gezakt</span>
                            @else
                            <span class="text-gray-600">N/B</span>
                            @endif
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                            <x-common.status-pill :variant="strtolower($attempt->status)"
                                :text="strtolower($attempt->status)" />
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed">
                            {{ $attempt->completed_at?->locale('nl')->translatedFormat('j F Y') ?? 'N/B' }}
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed">
                            <div class="flex-center">
                                <a href="{{ route('user.dashboard.results.show', $attempt->id) }}"
                                    class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                    title="Bekijken">
                                    <x-icons.eye class="size-4" />
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                            Je hebt nog geen examens gemaakt.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $attempts->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Laadstatus --}}
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="6" />
        </div>
    </div>
</section>