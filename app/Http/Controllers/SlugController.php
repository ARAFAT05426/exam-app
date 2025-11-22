<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;

class SlugController extends Controller
{
    /**
     * Handle a request for a dynamic slug.
     * Tries to find a Category first, then a Page.
     */
    public function show(string $slug)
    {
        // 1. Try to find an active Category
        $category = Category::where('slug', $slug)
            ->where('status', 'active')
            ->first();

        if ($category) {
            // If found, show the category view
            return view('pages.guest.categories.show', compact('category'));
        }

        // 2. If no category, try to find a Page
        $page = Page::where('slug', $slug)->firstOrFail();

        // If page is found, show the page view
        return view('pages.guest.show', compact('page'));
    }
}
