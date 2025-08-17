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

    public ?int $category = null;
    public ?int $brand = null;
    public string $search = '';
    public ?float $minPrice = null;
    public ?float $maxPrice = null;
    public ?string $series = null; // <-- new property

    public int $perPage = 6;
    public bool $isLoaded = false;

    protected $queryString = [
        'category' => ['except' => null],
        'brand' => ['except' => null],
        'series' => ['except' => null], // <-- new query string
        'search' => ['except' => ''],
        'minPrice' => ['except' => null],
        'maxPrice' => ['except' => null],
    ];

    public function mount(): void
    {
        $this->loadCategories();
        $this->loadBrands();
    }

    public function initialize(): void
    {
        $this->isLoaded = true;
    }

    public function hydrate(): void
    {
        // Normalize empty string query params to null or default values
        $this->category = $this->category === '' ? null : $this->category;
        $this->brand = $this->brand === '' ? null : $this->brand;
        $this->series = $this->series === '' ? null : $this->series;
        $this->minPrice = $this->minPrice === '' ? null : $this->minPrice;
        $this->maxPrice = $this->maxPrice === '' ? null : $this->maxPrice;
        $this->search = $this->search === null ? '' : $this->search;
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
            ->map(fn($category) => [
                'id' => $category->id,
                'name' => $category->name,
                'product_count' => $category->products_count,
            ])
            ->toArray();
    }

    public function loadBrands(): void
    {
        $this->brands = ProductBrand::active()
            ->hasProducts()
            ->ordered()
            ->withCount(['products' => fn($q) => $q->active()])
            ->get()
            ->map(fn($brand) => [
                'id' => $brand->id,
                'name' => $brand->name,
                'product_count' => $brand->products_count,
                'logo' => $brand->logo_url,
                'series' => collect(explode(',', $brand->series ?? []))
                    ->map(fn($s) => strtolower(str_replace(' ', '', $s)))
                    ->toArray(),
            ])
            ->toArray();
    }

    public function toggleCategory(int $id): void
    {
        $this->category = $this->category === $id ? null : $id;
    }

    public function toggleBrand(int $id): void
    {
        $this->brand = $this->brand === $id ? null : $id;
    }

    public function toggleSeries(?string $series): void
    {
        $this->series = $this->series === $series ? null : $series;
    }

    public function getProducts()
    {
        if (!$this->isLoaded) {
            return collect();
        }

        return Product::active()
            ->when($this->category, fn($q) => $q->where('product_category_id', $this->category))
            ->when($this->brand, fn($q) => $q->where('product_brand_id', $this->brand))
            ->when($this->series, fn($q) => $q->whereRaw(
                "REPLACE(LOWER(series), ' ', '') = ?",
                [$this->series]
            ))
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when(is_numeric($this->minPrice), fn($q) => $q->where('price', '>=', $this->minPrice))
            ->when(is_numeric($this->maxPrice), fn($q) => $q->where('price', '<=', $this->maxPrice))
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
