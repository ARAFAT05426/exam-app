<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        // Get all active categories to show in sidebar filter
        $categories = ProductCategory::where('status', 'active')
            ->whereHas('products')
            ->get();

        // Start product query
        $query = Product::query();

        // Filter by category slug
        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Filter by price range
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $min = (float) $request->input('min_price');
            $max = (float) $request->input('max_price');
            $query->whereBetween('price', [$min, $max]);
        }

        $products = $query->paginate(6)->withQueryString();

        return view('pages.guest.products.index', compact('products', 'categories'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // Get related products in the same category excluding the current product
        $related = Product::where('product_category_id', $product->product_category_id)->where('id', '!=', $product->id)->take(4)->get();

        return view('pages.guest.products.show', compact('product', 'related'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
