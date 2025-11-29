<?php

use Livewire\Volt\Component;

new class extends Component {
    public $user;

    public function mount()
    {
        $this->user = auth()->user(); // may be null
    }

    public function getFullAddressProperty()
    {
        if (!$this->user) {
            return 'Not provided';
        }

        $parts = [$this->user->address, $this->user->city, $this->user->state, $this->user->country, $this->user->postal_code];

        return implode(', ', array_filter($parts)) ?: 'Not provided';
    }
};
?>

<section class="p-5 md:p-8 bg-background space-y-5 shadow-3d">

    {{-- Greeting --}}
    <div>
        <h2 class="h4">
            Hello, {{ $user?->name ? ucwords($user->name) : 'Guest' }}!
        </h2>
        <p class="mt-1">
            From your dashboard you can view and update your account information.
        </p>
    </div>

    {{-- Account Information --}}
    <div class="bg-white border rounded-xs shadow-sm">
        <div class="p-5 border-b bg-gray-50">
            <h4 class="h6">Account Information</h4>
        </div>

        <div class="p-5 space-y-3">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="h8 font-semibold">Full Name</label>
                    <p>{{ $user?->name ?? 'Not provided' }}</p>
                </div>

                <div>
                    <label class="h8 font-semibold">Email</label>
                    <p>{{ $user?->email ?? 'Not provided' }}</p>
                </div>

                <div>
                    <label class="h8 font-semibold">Phone</label>
                    <p>{{ $user?->phone ?? 'Not provided' }}</p>
                </div>

                <div>
                    <label class="h8 font-semibold">Role</label>
                    <p class="capitalize">{{ $user?->role ?? 'Not provided' }}</p>
                </div>

            </div>

            <div>
                <label class="h8 font-semibold">Address</label>
                <p>{{ $this->fullAddress }}</p>
            </div>

        </div>
    </div>

    {{-- Quick Actions --}}
    @if ($user)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <a href="{{ route('user.dashboard.profile') }}"
                class="p-5 flex-center flex-col bg-blue-50 hover:bg-blue-100 rounded-xs transition-colors">
                <div class="text-blue-600 mb-2">
                    <svg class="size-8 md:size-12 xl:size-16" viewBox="0 0 24 24" fill="none">
                        <circle cx="9" cy="9" r="2" stroke="currentColor" stroke-width="1"></circle>
                        <path
                            d="M13 15C13 16.1046 13 17 9 17C5 17 5 16.1046 5 15C5 13.8954 6.79086 13 9 13C11.2091 13 13 13.8954 13 15Z"
                            stroke="currentColor" stroke-width="1"></path>
                        <path
                            d="M22 12C22 15.7712 22 17.6569 20.8284 18.8284C19.6569 20 17.7712 20 14 20H10C6.22876 20 4.34315 20 3.17157 18.8284C2 17.6569 2 15.7712 2 12C2 8.22876 2 6.34315 3.17157 5.17157C4.34315 4 6.22876 4 10 4H14C17.7712 4 19.6569 4 20.8284 5.17157C21.298 5.64118 21.5794 6.2255 21.748 7"
                            stroke="currentColor" stroke-width="1" stroke-linecap="round"></path>
                        <path d="M19 12H15" stroke="currentColor" stroke-width="1" stroke-linecap="round"></path>
                        <path d="M19 9H14" stroke="currentColor" stroke-width="1" stroke-linecap="round"></path>
                        <path d="M19 15H16" stroke="currentColor" stroke-width="1" stroke-linecap="round"></path>
                    </svg>
                </div>
                <span class="h7 font-medium text-blue-800">Edit Profile</span>
            </a>

            <a href="{{ route('user.dashboard.exams') }}"
                class="p-5 flex-center flex-col bg-orange-50 hover:bg-orange-100 rounded-xs transition-colors">
                <div class="text-orange-600 mb-2">
                    <svg class="size-8 md:size-12 xl:size-16" fill="currentColor" viewBox="0 0 256 256">
                        <path
                            d="M210.82861,69.17139l-40-40A4.00116,4.00116,0,0,0,168,28H88A12.01375,12.01375,0,0,0,76,40V60H56A12.01375,12.01375,0,0,0,44,72V216a12.01375,12.01375,0,0,0,12,12H168a12.01375,12.01375,0,0,0,12-12V196h20a12.01375,12.01375,0,0,0,12-12V72A4.00116,4.00116,0,0,0,210.82861,69.17139ZM172,216a4.00458,4.00458,0,0,1-4,4H56a4.00458,4.00458,0,0,1-4-4V72a4.00458,4.00458,0,0,1,4-4h78.34326L172,105.65674Zm32-32a4.00458,4.00458,0,0,1-4,4H180V104a4.00116,4.00116,0,0,0-1.17139-2.82861l-40-40A4.00116,4.00116,0,0,0,136,60H84V40a4.00458,4.00458,0,0,1,4-4h78.34326L204,73.65674Zm-64-32a4.0002,4.0002,0,0,1-4,4H88a4,4,0,0,1,0-8h48A4.0002,4.0002,0,0,1,140,152Zm0,32a4.0002,4.0002,0,0,1-4,4H88a4,4,0,0,1,0-8h48A4.0002,4.0002,0,0,1,140,184Z">
                        </path>
                    </svg>
                </div>
                <span class="h7 font-medium text-orange-800">Exams</span>
            </a>

        </div>
    @endif

</section>
