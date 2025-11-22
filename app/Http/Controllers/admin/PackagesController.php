<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package; // Import the Package Model

class PackagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.packages.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.index')
                ->withErrors(['failed' => 'Failed to load packages. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.packages.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.packages.index')
                ->withErrors(['failed' => 'Failed to load package creation form. Please try again.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logic to store the package goes here
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $package = Package::findOrFail($id);

            return view('pages.admin.packages.show', compact('package'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.packages.index')
                ->withErrors(['failed' => 'Failed to load package. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $package = Package::findOrFail($id);

            return view('pages.admin.packages.edit', compact('package'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.packages.index')
                ->withErrors(['failed' => 'Failed to load edit form. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Logic to update the package goes here
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Logic to delete the package goes here
        //
    }
}
