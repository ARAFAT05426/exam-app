<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.orders.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
                ->withErrors(['failed' => 'Failed to load products. Please try again.']);
        }
    }

    public function pending()
    {
        try {
            return view('pages.admin.orders.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
                ->withErrors(['failed' => 'Failed to load pending orders. Please try again.']);
        }
    }

    public function processing()
    {
        try {
            return view('pages.admin.orders.processing');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
                ->withErrors(['failed' => 'Failed to load processing orders. Please try again.']);
        }
    }

    public function shipped()
    {
        try {
            return view('pages.admin.orders.shipped');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
                ->withErrors(['failed' => 'Failed to load shipped orders. Please try again.']);
        }
    }

    public function delivered()
    {
        try {
            return view('pages.admin.orders.delivered');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
                ->withErrors(['failed' => 'Failed to load delivered orders. Please try again.']);
        }
    }

    public function cancelled()
    {
        try {
            return view('pages.admin.orders.cancelled');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
                ->withErrors(['failed' => 'Failed to load cancelled orders. Please try again.']);
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.orders.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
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
            $order = Order::findOrFail($id);

            return view('pages.admin.orders.edit', compact('order'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.index')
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
