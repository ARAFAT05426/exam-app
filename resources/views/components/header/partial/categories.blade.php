@php
    $categories = $categories ?? ['Electronics', 'Fashion', 'Books', 'Home & Garden', 'Toys', 'Beauty'];
    $chunks = array_chunk($categories, ceil(count($categories) / 2));
@endphp

<div x-data="{ open: false }" class="relative w-fit">
    <!-- Toggle Button -->
    <button @click="open=!open"
        class="px-3.5 py-2 flex items-center gap-1.5 whitespace-pre border-0.25 rounded-xs hover:border-primary transition-all duration-300">
        <!-- Menu Icon -->
        <svg class="size-4" fill="currentColor" viewBox="0 0 35 35" data-name="Layer 2"
            id="e73e2821-510d-456e-b3bd-9363037e93e3">
            <path
                d="M11.933,15.055H3.479A3.232,3.232,0,0,1,.25,11.827V3.478A3.232,3.232,0,0,1,3.479.25h8.454a3.232,3.232,0,0,1,3.228,3.228v8.349A3.232,3.232,0,0,1,11.933,15.055ZM3.479,2.75a.73.73,0,0,0-.729.728v8.349a.73.73,0,0,0,.729.728h8.454a.729.729,0,0,0,.728-.728V3.478a.729.729,0,0,0-.728-.728Z">
            </path>
            <path
                d="M11.974,34.75H3.52A3.233,3.233,0,0,1,.291,31.521V23.173A3.232,3.232,0,0,1,3.52,19.945h8.454A3.232,3.232,0,0,1,15.2,23.173v8.348A3.232,3.232,0,0,1,11.974,34.75ZM3.52,22.445a.73.73,0,0,0-.729.728v8.348a.73.73,0,0,0,.729.729h8.454a.73.73,0,0,0,.728-.729V23.173a.729.729,0,0,0-.728-.728Z">
            </path>
            <path
                d="M31.522,34.75H23.068a3.233,3.233,0,0,1-3.229-3.229V23.173a3.232,3.232,0,0,1,3.229-3.228h8.454a3.232,3.232,0,0,1,3.228,3.228v8.348A3.232,3.232,0,0,1,31.522,34.75Zm-8.454-12.3a.73.73,0,0,0-.729.728v8.348a.73.73,0,0,0,.729.729h8.454a.73.73,0,0,0,.728-.729V23.173a.729.729,0,0,0-.728-.728Z">
            </path>
            <path
                d="M27.3,15.055a7.4,7.4,0,1,1,7.455-7.4A7.437,7.437,0,0,1,27.3,15.055Zm0-12.3a4.9,4.9,0,1,0,4.955,4.9A4.935,4.935,0,0,0,27.3,2.75Z">
            </path>
        </svg>

        <span class="text-sm md:text-base">Browse Categories</span>

        <!-- Arrow Icon -->
        <svg :class="open ? 'rotate-180' : ''" class="ml-2.5 md:ml-5 size-3.5 transition-transform duration-300"
            viewBox="0 0 24 24" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd"
                d="M4.29289 8.29289C4.68342 7.90237 5.31658 7.90237 5.70711 8.29289L12 14.5858L18.2929 8.29289C18.6834 7.90237 19.3166 7.90237 19.7071 8.29289C20.0976 8.68342 20.0976 9.31658 19.7071 9.70711L12.7071 16.7071C12.3166 17.0976 11.6834 17.0976 11.2929 16.7071L4.29289 9.70711C3.90237 9.31658 3.90237 8.68342 4.29289 8.29289Z"
                fill="currentColor" />
        </svg>
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" x-transition @click.outside="open = false"
        class="mt-1.5 absolute w-full max-w-xs bg-light border-0.25 border-t-0 rounded-xs z-[1]">
        @foreach ($chunks as $chunk)
            <ul>
                @foreach ($chunk as $category)
                    <li class="px-3.5 py-2 text-sm hover:text-primary cursor-pointer transition-all border-t-0.25">
                        {{ $category }}
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</div>
