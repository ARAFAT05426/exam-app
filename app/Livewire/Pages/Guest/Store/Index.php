<?php

namespace App\Livewire\Pages\Guest\Store;

use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\WithPagination;
use Livewire\Component;

class Index extends Component
{
    use WithPagination;

    public array $categories = [];
    public ?int $category = null;
    public string $search = '';
    public ?float $minPrice = null;
    public ?float $maxPrice = null;
    public int $perPage = 6;
    public bool $isLoaded = false;

    protected $queryString = [
        'category' => ['except' => null],
        'search' => ['except' => ''],
        'minPrice' => ['except' => null],
        'maxPrice' => ['except' => null],
    ];

    public function mount(): void
    {
        $this->loadCategories();
    }

    public function loadCategories(): void
    {
        $this->categories = ProductCategory::getActiveHierarchy()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'product_count' => $category->products->count(),
                    'children' => $category->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'product_count' => $child->products->count(),
                        ];
                    })->toArray(),
                ];
            })
            ->toArray();
    }
    public function initialize(): void
    {
        $this->isLoaded = true;
    }

    public function updated($property): void
    {
        if (in_array($property, ['category', 'search', 'minPrice', 'maxPrice'])) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['category', 'search', 'minPrice', 'maxPrice']);
    }

    public function getProducts()
    {
        if (!$this->isLoaded) {
            return collect();
        }

        return Product::active()
            ->when(
                $this->category,
                fn($query) =>
                $query->where('product_category_id', $this->category)
            )
            ->when(
                $this->search,
                fn($query) =>
                $query->where('name', 'like', "%{$this->search}%")
            )
            ->when(
                is_numeric($this->minPrice),
                fn($query) =>
                $query->where('price', '>=', $this->minPrice)
            )
            ->when(
                is_numeric($this->maxPrice),
                fn($query) =>
                $query->where('price', '<=', $this->maxPrice)
            )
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
            'products' => $this->getProducts()
        ]);
    }
}
