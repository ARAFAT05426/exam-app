@php
    $items = [
        ['label' => 'Home', 'url' => route('home')],
        [
            'label' => Str::limit($product->slug, 20) ?? 'N/A',
            'url' => route('products.show', $product->slug),
        ],
    ];
@endphp

<x-guest-layout>
    {{-- Breadcrumb --}}
    <x-breadcrumb :title="'Product Details'" :items="$items" />
    {{-- Main Content --}}
    <livewire:pages.guest.store.show :product="$product" :related="$related" />
</x-guest-layout>
