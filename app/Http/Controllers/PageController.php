<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            return view('pages.admin.site.pages.index');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['failed' => $e->getMessage() ?: 'Failed to load pages. Please try again later.']);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.site.pages.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('site.hero-slides.index')
                ->withErrors(['failed' => 'Failed to load page creation form. Please try again.']);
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
    public function show(Page $page)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $page = Page::findOrFail($id);
            return view('pages.admin.site.pages.edit', compact('page'));
        } catch (\Exception $e) {
            return redirect()
                ->route('site.pages.index')
                ->withErrors(['failed' => 'Failed to load page. Please try again.']);
        }
    }

    /**
     * Update the specified page in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {

            // Handle OG image replacement
            if ($request->hasFile('og_image')) {
                // Delete old image
                if ($page->og_image && Storage::disk('public')->exists($page->og_image)) {
                    Storage::disk('public')->delete($page->og_image);
                }

                // Store new image
                $validated['og_image'] = $request->file('og_image')->store('og_images', 'public');
            }

            $page->update($validated);

            return redirect()
                ->route('site.pages.edit', $page->id)
                ->with('success', 'Page updated successfully.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['update_failed' => $e->getMessage() || 'Something went wrong while updating the page. Please try again.'])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        //
    }
}
