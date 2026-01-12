<?php

use Livewire\Volt\Component;
use App\Models\Review;

new class extends Component {
    public array $reviews = [];

    public function mount()
    {
        $this->reviews = Review::where('status', 'approved')->latest()->get()->toArray();
    }
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16 bg-primary/5" aria-label="Customer reviews">
    <div class="container space-y-6">

        @if (empty($reviews))
            <div class="text-center py-12">
                <p class="des text-lg md:text-xl italic">Op dit moment zijn er nog geen reviews.</p>
            </div>
        @else
            <div class="embla group">
                <div class="embla__viewport overflow-hidden" x-ref="viewport">
                    <div class="embla__container flex">

                        @foreach ($reviews as $review)
                            <div class="embla__slide w-full md:w-1/2 flex-shrink-0 px-1.5">
                                <div
                                    class="flex flex-col bg-light/50 backdrop-blur h-full p-5 md:p-8 lg:p-10 border border-primary/25">

                                    <blockquote class="mb-5 flex-1">
                                        <p class="h5 leading-relaxed line-clamp-6">
                                            "{{ $review['comment'] }}"
                                        </p>
                                    </blockquote>

                                    <div class="flex items-center gap-1 mb-4">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="size-5 md:size-8 lg:size-10 {{ $i <= $review['rating'] ? 'text-yellow-400' : 'text-gray-300' }} fill-current"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                            </svg>
                                        @endfor
                                        <span class="ml-2 des text-base">({{ $review['rating'] }}/5)</span>
                                    </div>

                                    <div class="flex items-center gap-3 pt-5 border-t">
                                        <div
                                            class="flex-shrink-0 px-3.5 py-2.5 rounded-sm bg-primary text-white flex-center h4 font-semibold">
                                            {{ strtoupper(substr($review['first_name'], 0, 1)) }}{{ strtoupper(substr($review['last_name'], 0, 1)) }}
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold h4 truncate">
                                                {{ $review['first_name'] }} {{ $review['last_name'] }}
                                            </p>
                                            @if (!empty($review['email']))
                                                <p class="des text-base truncate">{{ $review['email'] }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                @if (count($reviews) > 1)
                    <div class="embla__dots flex-center gap-2 mt-5"></div>
                @endif
            </div>

        @endif
    </div>
</section>


@push('scripts')
    <script src="https://unpkg.com/embla-carousel/embla-carousel.umd.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const emblaNode = document.querySelector(".embla");
            if (!emblaNode) return;

            const viewport = emblaNode.querySelector(".embla__viewport");
            const dotsContainer = emblaNode.querySelector(".embla__dots");

            const embla = EmblaCarousel(viewport, {
                loop: true,
                align: "start",
                skipSnaps: false
            });

            const dots = embla.scrollSnapList().map((_, index) => {
                const btn = document.createElement("button");
                btn.className = "h-2.5 w-4 rounded-sm bg-primary/25 transition-all";
                btn.setAttribute("aria-label", `Go to slide ${index + 1}`);

                btn.addEventListener("click", () => embla.scrollTo(index));

                dotsContainer.appendChild(btn);
                return btn;
            });

            function updateDots() {
                const selected = embla.selectedScrollSnap();
                dots.forEach((dot, index) => {
                    dot.classList.toggle("bg-primary", index === selected);
                    dot.classList.toggle("w-8", index === selected);
                });
            }

            embla.on("select", updateDots);
            updateDots();

            setInterval(() => embla.scrollNext(), 5000);
        });
    </script>
@endpush
