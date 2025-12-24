<?php

use App\Models\Category;

// Cached categories
$categories = cache()->rememberForever('nav_categories', function () {
    return Category::active()
        ->orderBy('order')
        ->get(['id', 'name', 'slug'])
        ->map(fn($cat) => [
            'name' => $cat->name,
            'url'  => route('slug.show', $cat->slug),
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
    ['name' => 'Blog', 'url' => route('blogs.index')],
    ['name' => 'Contact', 'url' => route('contact')]
]);

return $navItems;
