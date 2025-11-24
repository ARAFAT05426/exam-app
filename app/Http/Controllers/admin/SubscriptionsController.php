<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription; // Import the Subscription Model

class SubscriptionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.subscriptions.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.index')
                ->withErrors(['failed' => 'Failed to load subscriptions. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.subscriptions.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.subscriptions.index')
                ->withErrors(['failed' => 'Failed to load subscription creation form. Please try again.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logic to store the subscription is handled by the Livewire component
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $subscription = Subscription::findOrFail($id);

            return view('pages.admin.subscriptions.show', compact('subscription'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.subscriptions.index')
                ->withErrors(['failed' => 'Failed to load subscription. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $subscription = Subscription::findOrFail($id);

            return view('pages.admin.subscriptions.edit', compact('subscription'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.subscriptions.index')
                ->withErrors(['failed' => 'Failed to load edit form. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Logic to update the subscription is handled by the Livewire component
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Logic to delete the subscription is handled by the Livewire component
        //
    }
}
