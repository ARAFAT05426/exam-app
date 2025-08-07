@php
    $items = [
        ['label' => 'Home', 'url' => route('home')],
        [
            'label' => $product->category->name ?? 'Category',
            'url' => '',
            // 'url' => 'route('categories.show', $product->category->slug)',
        ],
        ['label' => Str::limit($product->sku, 20) ?? 'Product Details'],
    ];
@endphp




<x-guest-layout>
    {{-- Breadcrumb --}}
    <x-breadcrumb :title="'Product Details'" :items="$items" />
    {{-- Main Content --}}
    <livewire:pages.guest.store.show :product="$product" :related="$related" />
</x-guest-layout>
