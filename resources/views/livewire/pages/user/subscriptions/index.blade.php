<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Subscription;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    /**
     * Haal alleen de abonnementen op van de momenteel ingelogde gebruiker.
     */
    public function with(): array
    {
        $userId = auth()->id();

        // Als de gebruiker niet is ingelogd, retourneer een lege collectie.
        if (!$userId) {
            return [
                'subscriptions' => collect([]),
            ];
        }

        return [
            // Alleen de abonnementen van de ingelogde gebruiker ophalen.
            // We laden de 'package'-relatie eager om de pakketnaam te krijgen.
            'subscriptions' => Subscription::where('user_id', $userId)
                ->with('package')
                ->latest('created_at')
                ->paginate(10),
        ];
    }
};
?>

<section>
    <div class="p-5 md:p-8 bg-background space-y-5 shadow-3d custom-scroll overflow-x-auto">

        {{-- Tabel van de gebruikersabonnementen --}}
        <div class="w-full" wire:loading.remove>
            <table class="w-full text-sm border border-dashed">
                <thead class="bg-gray-50/50 uppercase">
                    <tr class="tracking-wider">
                        <th class="px-5 py-4 border border-dashed font-semibold text-left">Pakket</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Prijs</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Status</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Aangekocht op</th>
                        <th class="px-5 py-4 border border-dashed font-semibold text-center">Inzien</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $subscription)
                    <tr class="hover:bg-muted/75">
                        <td class="px-5 py-2.5 border border-dashed font-medium">
                            {{ $subscription->package?->name ?? 'Pakket niet gevonden' }}
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed">
                            €{{ number_format($subscription->price, 2, ',', '.') }}
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed font-semibold capitalize">
                            <x-common.status-pill :variant="strtolower($subscription->status)"
                                :text="strtolower($subscription->status)" />
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed">
                            {{ $subscription->created_at->locale('nl')->translatedFormat('j F Y')}}
                        </td>
                        <td class="px-5 py-2.5 text-center border border-dashed">
                            <div class="flex-center">
                                <a href="{{ route('user.dashboard.subscriptions.show', $subscription->id) }}"
                                    class="p-1.5 bg-blue-100 text-blue-600 hover:bg-blue-50 border-0.25 border-dashed border-blue-600 rounded-xs transition-colors duration-200"
                                    title="Bekijk">
                                    <x-icons.eye class="size-4" />
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 px-5 text-center italic border border-dashed opacity-75">
                            Je hebt nog geen pakketten geabonneerd.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5">
                {{ $subscriptions->links('pagination::tailwind') }}
            </div>
        </div>

        {{-- Laadstatus --}}
        <div class="w-full" wire:loading>
            <x-skeletons.table rows="10" cols="6" />
        </div>
    </div>
</section>