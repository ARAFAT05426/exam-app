<?php

use Livewire\Volt\Component;
use App\Models\Subscription;

new class extends Component {
    public Subscription $subscription;

    public function mount(Subscription $subscription)
    {
        // Controleer of de gebruiker zijn eigen abonnement bekijkt
        if ($subscription->user_id !== auth()->id()) {
            abort(403, 'Ongeautoriseerde actie.');
        }

        $this->subscription = $subscription;
    }
};
?>

<div class="p-5 md:p-8 bg-background space-y-5 shadow-3d">
    {{-- Header --}}
    <div class="flex-between">
        <div class="space-y-1.5">
            <h1 class="h4 font-montserrat">Gegevens</h1>
            <p class=" italic">Jouw aankoop en betalingsinformatie</p>
        </div>
        <div class="bg-primary/25 px-3.5 py-1.5 backdrop-blur-sm rounded-xs">
            <span class="text-primary font-medium">ID: #{{ $subscription->id }}</span>
        </div>
    </div>

    <div class="space-y-5">
        {{-- Grid voor Plan en Betalingsinfo --}}
        <div class="grid lg:grid-cols-2 gap-5">
            <!-- Abonnementsplan Kaart -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Aankoop
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Pakket:</span>
                        <span class="font-semibold">{{ $subscription->package?->name ?? 'Pakket niet gevonden' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Prijs:</span>
                        <span class="">{{ number_format($subscription->price, 2, ',', '.') }} €</span>
                    </div>
                </div>
            </div>

            <!-- Betalingsinformatie Kaart -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                        </path>
                    </svg>
                    Betalingsinformatie
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Status:</span>
                        <x-common.status-pill :variant="strtolower($subscription->status)"
                            :text="ucfirst($subscription->status)" />
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Methode:</span>
                        <span class="capitalize">{{ $subscription->payment_method ?? 'N.v.t.' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Transactie ID:</span>
                        <span class="text-xs">{{ $subscription->payment_id ?? 'N.v.t.' }}</span>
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
                Datums
            </h3>
            <div class="space-y-1">
                <div class="flex items-center justify-between">
                    <span class="text-base font-medium">Aangekocht op:</span>
                    <span class="">{{ $subscription->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-base font-medium">Laatst bijgewerkt:</span>
                    <span class="">{{ $subscription->updated_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Notities Sectie (indien aanwezig) -->
        @if ($subscription->notes)
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 flex items-center">
                <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Extra Notities
            </h3>
            <p class="whitespace-pre-wrap">{{ $subscription->notes }}</p>
        </div>
        @endif
    </div>
</div>