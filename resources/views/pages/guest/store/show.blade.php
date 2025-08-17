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
</x-guest-layout>
