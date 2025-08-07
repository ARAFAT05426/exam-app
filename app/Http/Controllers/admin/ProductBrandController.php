<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ProductBrand;
use Illuminate\Http\Request;

class ProductBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.products.brands.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.products.index')
                ->withErrors(['failed' => 'Failed to load product brands. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.products.brands.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.categories.index')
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
    public function edit($id)
    {
        try {
            $brand = ProductBrand::findOrFail($id);

            return view('pages.admin.products.brands.edit', compact('brand'));
        } catch (\Exception $e) {
            return redirect()
                ->route('site.hero-slides.index')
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
