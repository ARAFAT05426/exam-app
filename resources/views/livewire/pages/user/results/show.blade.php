<?php

use Livewire\Volt\Component;
use App\Models\ExamAttempt;
use Carbon\Carbon;

new class extends Component {
    public ExamAttempt $attempt;

    public function mount(ExamAttempt $attempt)
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Ongeautoriseerde actie.');
        }

        $this->attempt = $attempt->load('package');
    }

    /**
     * Zet tijd in seconden om naar H:i:s (professioneel, simpel, efficiënt).
     */
    public function formatTimeSpent(int $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }
};
?>

<div class="p-5 md:p-8 bg-background space-y-5 shadow-3d">
    {{-- Header --}}
    <div class="flex-between">
        <div class="space-y-1.5">
            <h1 class="h4 font-montserrat">Details examenuitslag</h1>
            <p class="italic">Jouw prestaties en examengegevens</p>
        </div>
        <div class="bg-primary/25 px-3.5 py-1.5 backdrop-blur-sm rounded-xs">
            <span class="text-primary font-medium">Attempt ID: #{{ $attempt->id }}</span>
        </div>
    </div>

    <div class="space-y-5">
        {{-- Grid voor Prestaties en Examengegevens --}}
        <div class="grid lg:grid-cols-2 gap-5">
            <!-- Prestaties Samenvatting Kaart -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Prestaties
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Cijfer:</span>
                        <span class="font-bold text-lg"> @php
                            $grade = $attempt->percentage !== null
                            ? number_format((($attempt->percentage / 100) * 9) + 1, 1, ',', '')
                            : null;
                            @endphp

                            {{ $grade ?? 'N/B' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Behaalde punten:</span>
                        <span class="">{{ $attempt->earned_points }} / {{ $attempt->total_points }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Tijdsduur:</span>
                        @if ($attempt->passed === true)
                        <span class="text-green-600 font-semibold">Geslaagd</span>
                        @elseif($attempt->passed === false)
                        <span class="text-red-600 font-semibold">Gezakt</span>
                        @else
                        <span class="text-gray-600 font-semibold">N/B</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Examengegevens Kaart -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    Examengegevens
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Pakket:</span>
                        <span class="font-semibold">{{ $attempt->package?->name ?? 'Pakket niet gevonden' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Status:</span>
                        @php
                        $exam_status = [
                        'in_progress' => 'Bezig',
                        'completed' => 'Voltooid',
                        'failed' => 'Niet geslaagd',
                        // Add more if needed
                        ];

                        $statusLabel = $exam_status[$attempt->status] ?? str_replace('_', ' ',
                        $attempt->status);
                        @endphp

                        <span class="capitalize">{{ $statusLabel }}</span>

                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Tijdsduur:</span>
                        <span class="">{{ $this->formatTimeSpent($attempt->time_spent) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Datums Kaart -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 flex items-center">
                <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                Data
            </h3>
            <div class="space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-base font-medium">Gestart op:</span>
                    <span class="">{{ $attempt->created_at->locale('nl')->translatedFormat('j F Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-base font-medium">Voltooid op:</span>
                    <span class="">{{ $attempt->completed_at?->locale('nl')->translatedFormat('j F Y') ?? 'Nog niet
                        voltooid' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>