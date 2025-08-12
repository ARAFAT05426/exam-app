<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            return view('pages.admin.site.banners.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('site.banners.index')
                ->withErrors(['failed' => 'Failed to load hero slides. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.site.banners.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('site.banners.index')
                ->withErrors(['failed' => 'Failed to load hero slide creation form. Please try again.']);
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
            $banner = Banner::findOrFail($id);

            return view('pages.admin.site.banners.edit', compact('banner'));
        } catch (\Exception $e) {
            return redirect()
                ->route('site.banners.index')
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
