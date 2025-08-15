<x-guest-layout :meta="$page">
    <livewire:sections.guest.welcome.hero-section />
    <livewire:sections.guest.welcome.exclusive-products />
    <livewire:sections.guest.welcome.promo-banners />
    <livewire:sections.guest.welcome.category-products />
    <livewire:sections.guest.welcome.popular-brands />

    <section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
        <div class="container">
            <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                {!! $page->content !!}
            </article>
        </div>
    </section>

    @php
        // Handle both array (from Eloquent cast) and JSON string formats
        $images = is_array($page->guarantee_warranty_images)
            ? $page->guarantee_warranty_images
            : json_decode($page->guarantee_warranty_images ?? '[]', true) ?? [];
    @endphp

    @if (!empty($images) && count($images) > 0)
        <section class="py-6 sm:py-8 md:py-10 lg:py-12">
            <div class="container">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 lg:gap-8">
                    @foreach ($images as $index => $imagePath)
                        @if ($imagePath && Storage::disk('public')->exists($imagePath))
                            <img src="{{ Storage::disk('public')->url($imagePath) }}"
                                alt="Guarantee & Warranty Certificate {{ $index + 1 }}"
                                class="aspect-4/3 object-cover group-hover:scale-105 transition-transform duration-300">
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-guest-layout>

<style>
    .prose {
        line-height: 1.6;
    }

    .prose h1 {
        font-size: 2rem;
        font-family: "Playfair Display", serif;
        font-weight: 700;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .prose h2 {
        font-size: 1.75rem;
        font-family: "Playfair Display", serif;
        font-weight: 600;
        margin-top: 1.25rem;
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .prose h3 {
        font-size: 1.5rem;
        font-family: "Playfair Display", serif;
        font-weight: 600;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .prose h4 {
        font-size: 1.25rem;
        font-family: "Playfair Display", serif;
        font-weight: 600;
        margin-top: 0.75rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .prose h5 {
        font-size: 1.125rem;
        font-family: "Playfair Display", serif;
        font-weight: 600;
        margin-top: 0.5rem;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }

    .prose h6 {
        font-size: 1rem;
        font-family: "Playfair Display", serif;
        font-weight: 600;
        margin-top: 0.5rem;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }

    .prose a {
        text-decoration: underline;
        font-weight: 500;
        transition: color 0.2s;
    }

    .prose ul,
    .prose ol {
        padding-left: 1.25rem;
        margin-top: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .prose ul {
        list-style-type: disc;
    }

    .prose ol {
        list-style-type: decimal;
    }

    .prose ul li,
    .prose ol li {
        margin-bottom: 0.25rem;
        padding-left: 0.25rem;
    }

    .prose table {
        width: 100%;
        margin: 1rem 0;
        border-collapse: collapse;
        overflow-x: auto;
        display: block;
    }

    .prose tr {
        border-bottom: 1px solid hsl(240 5.9% 90%);
    }

    .prose th {
        background-color: hsl(240 5.9% 90%);
        text-align: left;
        font-weight: 600;
    }

    .prose td,
    .prose th {
        padding: 0.75rem;
        vertical-align: top;
    }

    .prose img {
        max-width: 100%;
        height: auto;
        margin: 1rem 0;
        border-radius: 0.375rem;
    }

    .prose blockquote {
        border-left: 2.5px solid hsl(240 5.9% 90%);
        padding-left: 1rem;
        font-style: italic;
        margin: 1rem 0;
    }

    @media (min-width: 640px) {
        .prose h1 {
            font-size: 2.5rem;
        }

        .prose h2 {
            font-size: 2rem;
        }

        .prose h3 {
            font-size: 1.75rem;
        }

        .prose h5 {
            font-size: 1.25rem;
        }

        .prose h6 {
            font-size: 1.125rem;
        }
    }

    @media (min-width: 768px) {
        .prose h1 {
            font-size: 3rem;
        }

        .prose h2 {
            font-size: 2.25rem;
        }

        .prose h3 {
            font-size: 2rem;
        }

        .prose h4 {
            font-size: 1.5rem;
        }

        .prose h5 {
            font-size: 1.375rem;
        }

        .prose h6 {
            font-size: 1.25rem;
        }

        .prose table {
            display: table;
        }
    }
</style>
