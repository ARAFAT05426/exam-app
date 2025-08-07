<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.products.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('site.hero-slides.index')
                ->withErrors(['failed' => 'Failed to load products. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.products.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('site.hero-slides.index')
                ->withErrors(['failed' => 'Failed to load product creation form. Please try again.']);
        }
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $product = Product::findOrFail($id);
            return view('pages.admin.products.edit', [
                'product' => $product,
                'id' => $product->id // Add this line
            ]);
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.products.index')
                ->withErrors(['failed' => 'Failed to load edit form. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
