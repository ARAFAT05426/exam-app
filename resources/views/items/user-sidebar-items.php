<?php
return [
    [
        'id' => 1,
        'title' => 'Dashboard',
        'path' => route('dashboard.index'),
        'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none">
                        <path d="M9 16C9.85 16.63 10.88 17 12 17s2.15-.37 3-1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M21.64 12.96l-.28 1.94c-.49 3.39-.73 5.08-1.9 6.1C18.28 22 16.55 22 13.1 22h-2.2C7.45 22 5.72 22 4.55 20.99c-1.17-1.01-1.41-2.71-1.9-6.1L2.36 12.96c-.38-2.64-.57-3.96-.02-5.08.54-1.11 1.69-1.8 3.99-3.17l1.38-.82C9.8 2.62 10.85 2 12 2s2.2.62 4.29 1.87l1.39.82c2.3 1.37 3.44 2.06 3.99 3.17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>',
    ],
    [
        'id' => 2,
        'title' => 'Profile',
        'path' => route('dashboard.profile'),
        'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4S8 5.79 8 8s1.79 4 4 4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M4 20c0-3.31 3.13-6 7-6h2c3.87 0 7 2.69 7 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>',
    ],
    [
        'id' => 3,
        'title' => 'Orders',
        'path' => route('dashboard.orders'),
        'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none">
                        <path d="M3 3h18v4H3V3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M3 7l2 14h14l2-14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>',
    ]
];
