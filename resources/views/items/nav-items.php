<?php

use App\Models\Category;

// Cached categories
$categories = cache()->rememberForever('nav_categories', function () {
    return Category::active()
        ->orderBy('order')
        ->get(['id', 'name', 'slug']) // 1. ADD 'slug' to the selected columns
        ->map(fn($cat) => [
            'name' => $cat->name,
            'url'  => route('slug.show', $cat->slug), // 2. USE the correct route name
        ])
        ->toArray();
});

// Start with Home
$navItems = [
    ['name' => 'Home', 'url' => route('home')]
];

// Add categories after Home if they exist
if (!empty($categories)) {
    $navItems = array_merge($navItems, $categories);
}

// Add remaining static items
$navItems = array_merge($navItems, [
    ['name' => 'Blogs', 'url' => route('blogs.index')],
    ['name' => 'Contact', 'url' => route('contact')]
]);

return $navItems;
