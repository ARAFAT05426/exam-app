<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog; // Import the Blog Model

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.blogs.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.index')
                ->withErrors(['failed' => 'Failed to load blogs. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.blogs.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.blogs.index')
                ->withErrors(['failed' => 'Failed to blog creation form. Please try again.']);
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
        try {
            $blog = Blog::findOrFail($id);

            return view('pages.admin.blogs.show', compact('blog'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.blogs.index')
                ->withErrors(['failed' => 'Failed to load blog post. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $blog = Blog::findOrFail($id);

            return view('pages.admin.blogs.edit', compact('blog'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.reviews.index')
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
