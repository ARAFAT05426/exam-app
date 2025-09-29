<?php

use Livewire\Volt\Component;
use App\Models\Contact;

new class extends Component {
    public Contact $contact;

    public function mount(Contact $contact)
    {
        $this->contact = $contact;
    }
}; ?>

<div class="bg-light p-5 space-y-5">
    <div class="flex-between">
        <div class="space-y-1.5">
            <h1 class="h4 font-montserrat">Contact Details</h1>
            <p class="des italic">Customer inquiry information</p>
        </div>
        <div class="bg-primary/25 px-3.5 py-1.5 backdrop-blur-sm rounded-xs">
            <span class="text-primary font-medium">ID: #{{ $contact->id }}</span>
        </div>
    </div>
    <div class="space-y-5">

        <div class="grid lg:grid-cols-2 gap-5">
            <!-- Personal Information Card -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Personal Information
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">First Name:</span>
                        <span class="des">{{ $contact->first_name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Last Name:</span>
                        <span class="des">{{ $contact->last_name }}</span>
                    </div>
                </div>
            </div>

            <!-- Contact Information Card -->
            <div class="p-5 space-y-3.5 rounded-xs border-0.25">
                <h3 class="h6 flex items-center">
                    <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                    Contact Details
                </h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Email:</span>
                        <span class="des">{{ $contact->email }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Phone:</span>
                        <span class="des">{{ $contact->phone ?? 'Not provided' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Subject Section -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 flex items-center">
                <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                    </path>
                </svg>
                Subject
            </h3>
            <p class="des">{{ $contact->subject }}</p>
        </div>

        <!-- Message Section -->
        <div class="p-5 space-y-3.5 rounded-xs border-0.25">
            <h3 class="h6 flex items-center">
                <svg class="size-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Message
            </h3>
            <p class="des">{{ $contact->message }}</p>
        </div>

        <div class="p-5 flex-between rounded-xs border-0.25">
            <span class="text-base font-medium">Received:</span>
            <span class="des">{{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 justify-center">
            <!-- Email Reply Button -->
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ urlencode($contact->subject) }}&body={{ urlencode('Dear ' . $contact->first_name . ' ' . $contact->last_name . ',' . "\n\n" . 'Thank you for contacting us regarding: ' . $contact->subject . "\n\n" . 'Best regards,' . "\n" . 'Customer Service Team') }}"
                class="btn-primary px-5 py-2.5 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                </svg>
                Reply via Email
            </a>

            <!-- Call Button (if phone exists) -->
            @if ($contact->phone)
                <a href="tel:{{ $contact->phone }}" class="btn-primary px-5 py-2.5 inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                        </path>
                    </svg>
                    Call Customer
                </a>
            @endif
        </div>
    </div>
</div>
