<?php

namespace App\Livewire\Pages\Guest\Store;

use App\Models\Product;
use App\Models\ProductBrand;
use App\Models\ProductCategory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public array $categories = [];
    public array $brands = [];

    public $category = null;
    public $brand = null;
    public $search = '';
    public $minPrice = null;
    public $maxPrice = null;
    public $series = null;

    public int $perPage = 6;
    public bool $isLoaded = false;

    protected $query = [
        'category' => ['except' => null],
        'brand' => ['except' => null],
        'series' => ['except' => null],
        'search' => ['except' => ''],
        'minPrice' => ['except' => null],
        'maxPrice' => ['except' => null],
    ];

    public function mount(): void
    {
        $this->loadCategories();
        $this->loadBrands();
        $this->normalize();
    }

    public function hydrate(): void
    {
        $this->normalize();
    }

    private function normalize(): void
    {
        foreach (['category', 'brand', 'minPrice', 'maxPrice', 'series', 'search'] as $filter) {
            $this->$filter = $this->$filter === '' ? null : $this->$filter;
        }

        $this->search = $this->search ?? '';
    }

    public function initialize(): void
    {
        $this->isLoaded = true;
    }

    public function updated($property): void
    {
        if (in_array($property, ['category', 'brand', 'series', 'search', 'minPrice', 'maxPrice'])) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['category', 'brand', 'series', 'search', 'minPrice', 'maxPrice']);
    }

    public function loadCategories(): void
    {
        $this->categories = ProductCategory::activeProducts()
            ->withCount('products')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'product_count' => $c->products_count,
            ])->toArray();
    }

    public function loadBrands(): void
    {
        $this->brands = ProductBrand::active()
            ->hasProducts()
            ->ordered()
            ->withCount(['products' => fn($q) => $q->active()])
            ->get()
            ->map(fn($b) => [
                'id' => $b->id,
                'name' => $b->name,
                'product_count' => $b->products_count,
                'logo' => $b->logo_url,
                'series' => collect(explode(',', $b->series ?? []))
                    ->map(fn($s) => strtolower(str_replace(' ', '', $s)))
                    ->toArray(),
            ])->toArray();
    }

    // Generic toggle method for any filter
    public function toggleFilter(string $filter, $value): void
    {
        if (!property_exists($this, $filter)) return;
        $this->$filter = $this->$filter == $value ? null : $value;
    }

    public function getProducts()
    {
        if (!$this->isLoaded) return collect();

        return Product::active()
            ->when($this->category, fn($q) => $q->where('product_category_id', (int)$this->category))
            ->when($this->brand, fn($q) => $q->where('product_brand_id', (int)$this->brand))
            ->when($this->series, fn($q) => $q->whereRaw(
                "REPLACE(LOWER(series), ' ', '') = ?",
                [$this->series]
            ))
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when(is_numeric($this->minPrice), fn($q) => $q->where('price', '>=', (float)$this->minPrice))
            ->when(is_numeric($this->maxPrice), fn($q) => $q->where('price', '<=', (float)$this->maxPrice))
            ->latest()
            ->paginate($this->perPage);
    }

    public function getCount(): int
    {
        return Product::active()->count();
    }

    public function render()
    {
        return view('livewire.pages.guest.store.index', [
            'products' => $this->getProducts(),
        ]);
    }
}
