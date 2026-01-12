<?php

use Livewire\Volt\Component;
use App\Models\Subscription;
use Barryvdh\DomPDF\Facade\Pdf;

new class extends Component {
    public Subscription $subscription;

    public float $subtotal;
    public float $vat;
    public float $total;

    public function mount(Subscription $subscription)
    {
        if ($subscription->user_id !== auth()->id()) {
            abort(403, 'Ongeautoriseerde actie.');
        }

        $this->subscription = $subscription;

        $this->subtotal = (float) $subscription->price;
        $this->vat = $this->subtotal * 0.21;
        $this->total = $this->subtotal + $this->vat;
    }

    public function downloadInvoice()
    {
        $pdf = Pdf::loadView('pdf.subscription', [
            'subscription' => $this->subscription,
            'user' => auth()->user(),
            'subtotal' => $this->subtotal,
            'vat' => $this->vat,
            'total' => $this->total,
        ])->setPaper('a4');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'factuur-' . str_pad($this->subscription->id, 6, '0', STR_PAD_LEFT) . '.pdf'
        );
    }
}; ?>

<div class="p-5 md:p-8 bg-background space-y-5 shadow-3d">

    {{-- Header --}}
    <div class="flex-between">
        <div class="space-y-1.5">
            <h1 class="h4 font-montserrat">Gegevens</h1>
            <p class="italic">Jouw aankoop en betalingsinformatie</p>
        </div>

        <button wire:click="downloadInvoice"
            class="btn bg-surface flex items-center gap-2 px-3.5 py-1.5 border-0.25 rounded-xs transition-all">
            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Download factuur (PDF)
        </button>
    </div>

    <div class="space-y-5">

        {{-- Aankoop & Betaling --}}
        <div class="grid lg:grid-cols-2 gap-5">

            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Aankoop
                </h3>

                <div class="space-y-1">
                    <div class="flex-between">
                        <span class="font-medium">Pakket:</span>
                        <span class="font-semibold">{{ $subscription->package?->name ?? 'Niet gevonden' }}</span>
                    </div>

                    <div class="flex-between">
                        <span class="font-medium">Subtotaal:</span>
                        <span>€ {{ number_format($subtotal, 2, ',', '.') }}</span>
                    </div>

                    <div class="flex-between">
                        <span class="font-medium">BTW (21%):</span>
                        <span>€ {{ number_format($vat, 2, ',', '.') }}</span>
                    </div>

                    <div class="flex-between font-semibold">
                        <span>Totaal:</span>
                        <span>€ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>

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
                    <div class="flex-between">
                        <span class="font-medium">Status:</span>
                        <x-common.status-pill :variant="strtolower($subscription->status)"
                            :text="ucfirst($subscription->status)" />
                    </div>

                    <div class="flex-between">
                        <span class="font-medium">Methode:</span>
                        <span class="capitalize">{{ $subscription->payment_method ?? 'N.v.t.' }}</span>
                    </div>

                    <div class="flex-between">
                        <span class="font-medium">Transactie ID:</span>
                        <span class="text-xs">{{ $subscription->payment_id ?? 'N.v.t.' }}</span>
                    </div>

                    <div class="flex-between">
                        <span class="font-medium">Bestelnummer:</span>
                        <span>#{{ str_pad($subscription->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data --}}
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
                <div class="flex-between">
                    <span class="font-medium">Besteld op:</span>
                    <span>{{ $subscription->created_at->locale('nl')->translatedFormat('j F Y') }}</span>
                </div>

                <div class="flex-between">
                    <span class="font-medium">Bijgewerkt op:</span>
                    <span>{{ $subscription->updated_at->locale('nl')->translatedFormat('j F Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Notities --}}
        @if ($subscription->notes)
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 flex items-center">
                <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Extra notities
            </h3>

            <p class="whitespace-pre-wrap">{{ $subscription->notes }}</p>
        </div>
        @endif

    </div>
</div>