<?php

use Livewire\Volt\Component;
use App\Models\Faq;

new class extends Component {
    public array $faqs = [];

    public function mount(): void
    {
        // Fetch only 10 active FAQs ordered by sort_order
        $this->faqs = Faq::active()->ordered()->take(10)->get()->toArray();
    }
};
?>

<section class="relative py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-8 items-start">
        <div class="space-y-2.5 md:space-y-3.5 lg:space-y-5 md:sticky md:top-36">
            <h2 class="h3 font-semibold">
                <span class="text-primary">Vragen?</span>
                Wij hebben de antwoorden!
            </h2>

            <p class="des text-base md:text-lg leading-relaxed">
                Alles wat je wilt weten over het rekenexamen en onze diensten. Vind snel antwoorden op jouw vragen en
                ontdek hoe je voorbereid het examen in kan gaan.
            </p>

            <a href="{{ route('faqs') }}"
                class="mt-3.5 md:mt-5 inline-block font-semibold btn-secondary px-5 md:px-8 py-2.5 hover:shadow-lg">
                Bekijk alle vragen
            </a>
        </div>

        @if (empty($faqs))
        <div class="text-center py-12">
            <p class="des italic">Er zijn momenteel geen veelgestelde vragen beschikbaar.</p>
        </div>
        @else
        <div class="space-y-3.5">
            @foreach ($faqs as $faq)
            <x-common.accordion :title="$faq['question']" :is-open="false">
                {!! nl2br(e($faq['answer'])) !!}
            </x-common.accordion>
            @endforeach
        </div>
        @endif
    </div>
</section>