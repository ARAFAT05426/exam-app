<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question; // Import the Question Model

class QuestionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.admin.questions.index');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.index')
                ->withErrors(['failed' => 'Failed to load questions. Please try again.']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            return view('pages.admin.questions.create');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.questions.index')
                ->withErrors(['failed' => 'Failed to load question creation form. Please try again.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Logic to store the question is likely handled by a Livewire component
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $question = Question::findOrFail($id);

            return view('pages.admin.questions.show', compact('question'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.questions.index')
                ->withErrors(['failed' => 'Failed to load question. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $question = Question::findOrFail($id);

            return view('pages.admin.questions.edit', compact('question'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.questions.index')
                ->withErrors(['failed' => 'Failed to load edit form. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Logic to update the question is likely handled by a Livewire component
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Logic to delete the question is likely handled by a Livewire component
        //
    }
}
