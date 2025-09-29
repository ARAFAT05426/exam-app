@php
    $items = [
        ['label' => 'Home', 'url' => route('home')],
        [
            'label' => Str::limit($product->name, 20) ?? 'N/A', // Changed from slug to name for better readability
            'url' => route('products.show', $product->slug),
        ],
    ];

    // Prepare meta data for the product with enhanced defaults
    $meta = (object) [
        'meta_title' => $product->meta_title ?: "$product->name | " . config('app.name'),
        'meta_description' =>
            $product->meta_description ?:
            Str::limit(strip_tags($product->short_description ?: $product->description), 150),
        'meta_keywords' =>
            $product->meta_keywords ?:
            implode(', ', [
                $product->name,
                $product->productBrand->name ?? null,
                $product->productCategory->name ?? null,
                $product->series ?? null,
            ]),
        'canonical_url' => route('products.show', $product->slug),
        'og_type' => 'product',
        'og_title' => $product->meta_title ?: "$product->name | " . config('app.name'),
        'og_description' =>
            $product->meta_description ?:
            Str::limit(strip_tags($product->short_description ?: $product->description), 150),
        'og_image' => $product->image ? Storage::url($product->image) : asset('images/404-image.png'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => $product->meta_title ?: "$product->name | " . config('app.name'),
        'twitter_description' =>
            $product->meta_description ?:
            Str::limit(strip_tags($product->short_description ?: $product->description), 150),
        'twitter_image' => $product->image ? Storage::url($product->image) : asset('images/404-image.png'),
    ];

    // Add product schema markup (for rich snippets)
    $schemaMarkup = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => strip_tags($product->short_description ?: $product->description),
        'brand' => [
            '@type' => 'Brand',
            'name' => $product->productBrand->name ?? 'Generic',
        ],
        'sku' => $product->sku,
        'offers' => [
            '@type' => 'Offer',
            'url' => route('products.show', $product->slug),
            'priceCurrency' => 'USD', // Adjust based on your currency
            'price' => $product->price,
            'priceValidUntil' => now()->addYear()->format('Y-m-d'),
            'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
        ],
    ];

    if ($product->image) {
        $schemaMarkup['image'] = Storage::url($product->image);
    }
@endphp

<x-guest-layout :meta="$meta">
    {{-- Breadcrumb --}}
    <x-common.breadcrumb :title="'Product Details'" :items="$items" />

    {{-- Schema.org markup --}}
    <script type="application/ld+json">
        {!! json_encode($schemaMarkup) !!}
    </script>

    {{-- Main Content --}}
    <livewire:pages.guest.store.show :product="$product" :related="$related" />


    {{-- Related Products --}}
    <section class="py-5 sm:py-6 md:py-8 lg:py-10 xl:py-12">
        <div class="container space-y-5 md:space-y-5">
            <h3 class="h4 font-montserrat">Related products</h3>
            <div>
                <div wire:loading.remove class="contents">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                        @forelse ($related as $product)
                            <livewire:cards.item :product="$product" :wire:key="'related-'.$product->id" />
                        @empty
                            <div class="col-span-full min-h-40 flex-center">
                                <p class="text-center opacity-75">No related products found.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>

<style>
    .prose {
        line-height: 1.6;
    }

    .prose h1 {
        font-size: 2rem;
        font-family: "Open Sans", serif;
        font-weight: 700;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .prose h2 {
        font-size: 1.75rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 1.25rem;
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .prose h3 {
        font-size: 1.5rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .prose h4 {
        font-size: 1.25rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 0.75rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .prose h5 {
        font-size: 1.125rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 0.5rem;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }

    .prose h6 {
        font-size: 1rem;
        font-family: "Open Sans", serif;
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
        table-layout: fixed;
        /* ensures equal column distribution */
        margin: 1rem 0;
        border-collapse: collapse;
    }

    .prose tr {
        border-bottom: 0.25px solid hsl(240 5.9% 90%);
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

        /* wrapping rules */
        word-wrap: break-word;
        /* legacy */
        overflow-wrap: break-word;
        /* modern */
        white-space: normal !important;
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
