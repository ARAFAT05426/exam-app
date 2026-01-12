<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;

class SlugController extends Controller
{
    /**
     * Handle a request for a dynamic slug.
     * Tries to find an active Category first, then a Page.
     */
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('status', 'active')
            ->first();

        if ($category) {
            $page = $category;

            return view('pages.guest.categories.show', compact('category', 'page'));
        }

        $page = Page::where('slug', $slug)->firstOrFail();

        $meta = $page;

        return view('pages.guest.show', compact('page'));
    }
}
