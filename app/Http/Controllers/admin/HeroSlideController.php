<?php

namespace App\Http\Controllers\admin;

use App\Models\HeroSlide;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            return view('pages.admin.site.hero-slides.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('site.hero-slides.index')
                ->withErrors(['failed' => 'Failed to load hero slides. Please try again.']);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    /**
     * Show the form for creating a new hero slide.
     */
    public function create()
    {
        try {
            return view('pages.admin.site.hero-slides.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('site.hero-slides.index')
                ->withErrors(['failed' => 'Failed to load hero slide creation form. Please try again.']);
        }
    }

    /**
     * Store a newly created hero slide in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(HeroSlide $heroSlide)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $slide = HeroSlide::findOrFail($id);

            return view('pages.admin.site.hero-slides.edit', compact('slide'));
        } catch (\Exception $e) {
            return redirect()
                ->route('site.hero-slides.index')
                ->withErrors(['failed' => 'Failed to load edit form. Please try again.']);
        }
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'sub_heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'bg_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'button_text' => 'nullable|string|max:50',
            'button_link' => 'nullable|url',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'required|integer|min:0',
        ]);
        try {

            // Handle background image replacement
            if ($request->hasFile('bg_image')) {
                // Delete old image
                if ($heroSlide->bg_image && Storage::disk('public')->exists($heroSlide->bg_image)) {
                    Storage::disk('public')->delete($heroSlide->bg_image);
                }

                // Store new image
                $validated['bg_image'] = $request->file('bg_image')->store('hero-slides', 'public');
            } else {
                // Keep the existing image if no new one was uploaded
                unset($validated['bg_image']);
            }

            $heroSlide->update($validated);

            return redirect()
                ->route('site.hero-slides.edit', $heroSlide->id)
                ->with('success', 'Hero slide updated successfully.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['update_failed' => $e->getMessage() ?: 'Something went wrong while updating the hero slide. Please try again.'])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroSlide $heroSlide)
    {
        try {
            // Delete image if it exists
            if ($heroSlide->image && Storage::disk('public')->exists($heroSlide->image)) {
                Storage::disk('public')->delete($heroSlide->image);
            }

            // Delete the hero slide
            $heroSlide->delete();

            return redirect()
                ->route('site.hero-slides.index')
                ->with('success', 'Hero slide deleted successfully.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->back()
                ->withErrors(['delete_failed' => $e->getMessage() ?: 'Something went wrong while deleting the hero slide. Please try again.']);
        }
    }
}
