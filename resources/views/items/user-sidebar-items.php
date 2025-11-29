<?php
return [
    [
        'id' => 1,
        'title' => 'Dashboard',
        'path' => route('user.dashboard.index'),
        'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none">
                        <path d="M9 16C9.85 16.63 10.88 17 12 17s2.15-.37 3-1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M21.64 12.96l-.28 1.94c-.49 3.39-.73 5.08-1.9 6.1C18.28 22 16.55 22 13.1 22h-2.2C7.45 22 5.72 22 4.55 20.99c-1.17-1.01-1.41-2.71-1.9-6.1L2.36 12.96c-.38-2.64-.57-3.96-.02-5.08.54-1.11 1.69-1.8 3.99-3.17l1.38-.82C9.8 2.62 10.85 2 12 2s2.2.62 4.29 1.87l1.39.82c2.3 1.37 3.44 2.06 3.99 3.17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>',
    ],
    [
        'id' => 2,
        'title' => 'Exams',
        'path' => route('user.dashboard.exams'),
        'icon' => '<svg class="size-6" fill="currentColor" viewBox="0 0 256 256">
                        <path
                            d="M210.82861,69.17139l-40-40A4.00116,4.00116,0,0,0,168,28H88A12.01375,12.01375,0,0,0,76,40V60H56A12.01375,12.01375,0,0,0,44,72V216a12.01375,12.01375,0,0,0,12,12H168a12.01375,12.01375,0,0,0,12-12V196h20a12.01375,12.01375,0,0,0,12-12V72A4.00116,4.00116,0,0,0,210.82861,69.17139ZM172,216a4.00458,4.00458,0,0,1-4,4H56a4.00458,4.00458,0,0,1-4-4V72a4.00458,4.00458,0,0,1,4-4h78.34326L172,105.65674Zm32-32a4.00458,4.00458,0,0,1-4,4H180V104a4.00116,4.00116,0,0,0-1.17139-2.82861l-40-40A4.00116,4.00116,0,0,0,136,60H84V40a4.00458,4.00458,0,0,1,4-4h78.34326L204,73.65674Zm-64-32a4.0002,4.0002,0,0,1-4,4H88a4,4,0,0,1,0-8h48A4.0002,4.0002,0,0,1,140,152Zm0,32a4.0002,4.0002,0,0,1-4,4H88a4,4,0,0,1,0-8h48A4.0002,4.0002,0,0,1,140,184Z">
                        </path>
                    </svg>',
    ],
    [
        'id' => 3,
        'title' => 'Profile',
        'path' => route('user.dashboard.profile'),
        'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4S8 5.79 8 8s1.79 4 4 4z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M4 20c0-3.31 3.13-6 7-6h2c3.87 0 7 2.69 7 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>',
    ],
    [
        'id' => 4,
        'title' => 'Billing',
        'path' => route('user.dashboard.profile'),
        'icon' => '<svg class="size-5" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M22 12C22 8.22876 22 6.34315 20.8284 5.17157C19.6569 4 17.7712 4 14 4H10C6.22876 4 4.34315 4 3.17157 5.17157C2 6.34315 2 8.22876 2 12C2 15.7712 2 17.6569 3.17157 18.8284C4.34315 20 6.22876 20 10 20H14C17.7712 20 19.6569 20 20.8284 18.8284C21.4816 18.1752 21.7706 17.3001 21.8985 16"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M10 16H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M14 16H12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    <path d="M2 10L7 10M22 10L11 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                </svg>',
    ],
    [
        'id' => 5,
        'title' => 'Results',
        'path' => route('user.dashboard.index'),
        'icon' => '<svg class="size-5" viewBox="0 0 1920 1920" fill="currentColor">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M746.667 106.667V1493.33H1173.33V106.667H746.667ZM1056 224H864V1376H1056V224ZM106.667 533.333H533.333V1493.33H106.667V533.333ZM224 650.667H416V1376H224V650.667Z">
                    </path>
                    <path d="M1920 1706.67H0V1824H1920V1706.67Z"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M1386.67 746.667H1813.33V1493.33H1386.67V746.667ZM1504 864H1696V1376H1504V864Z"></path>
                </svg>',
    ],

];
