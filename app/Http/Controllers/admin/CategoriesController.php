<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; // Import the Category Model

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.categories.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.index')
                ->withErrors(['failed' => 'Failed to load categories. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.categories.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.categories.index')
                ->withErrors(['failed' => 'Failed to load category creation form. Please try again.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logic to store the category goes here
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $category = Category::findOrFail($id);

            return view('pages.admin.categories.show', compact('category'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.categories.index')
                ->withErrors(['failed' => 'Failed to load category. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $category = Category::findOrFail($id);

            return view('pages.admin.categories.edit', compact('category'));
        } catch (\Exception $e) {
            // Note: The original blog controller had a typo here ('admin.reviews.index').
            // This has been corrected to redirect to the categories index.
            return redirect()
                ->route('admin.categories.index')
                ->withErrors(['failed' => 'Failed to load edit form. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Logic to update the category goes here
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Logic to delete the category goes here
        //
    }
}
