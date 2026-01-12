<?php

use Livewire\Volt\Component;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\SiteSetting;
new class extends Component {
    public Contact $contact;

    // ===== REPLY FORM PROPERTIES =====
    public bool $showReplyForm = false;
    public string $reply_subject = '';
    public string $reply_message = '';

    public function mount(Contact $contact)
    {
        $this->contact = $contact;
        // Pre-fill the subject line
        $this->reply_subject = 'Re: ' . $this->contact->subject;
    }

    public function toggleReplyForm()
    {
        $this->showReplyForm = !$this->showReplyForm;
    }

    public function sendReply()
    {
        // Validate input
        $this->validate([
            'reply_subject' => 'required|string|max:255',
            'reply_message' => 'required|string',
        ]);

        try {
            $settings = SiteSetting::first();
            $site_name = $settings->site_name ?? config('app.name');
            $from = config('mail.from.address');

            // Send email
            Mail::raw($this->reply_message, function ($message) use ($site_name, $from) {
                $message->to($this->contact->email)
                        ->subject($this->reply_subject)
                        ->from($from, $site_name);
            });

            // Append reply to the original message in the DB
            $timestamp = now()->format('d-m-Y H:i');
            $replyRecord = "\n\n--- Replied on {$timestamp} ---\n{$this->reply_message}";
            $this->contact->update([
                'message' => $this->contact->message . $replyRecord
            ]);

            session()->flash('success', 'Reply sent successfully to ' . $this->contact->email);

            // Reset form and hide it
            $this->showReplyForm = false;
            $this->reply_message = '';

        } catch (\Exception $e) {
            Log::error('Admin Reply Failed: ' . $e->getMessage());
            session()->flash('error', 'Failed to send reply.');
        }
    }

}; ?>

<section class="bg-background p-5 space-y-5">
    <div class="flex-between">
        <div class="space-y-1.5">
            <h1 class="h4 font-montserrat">Contact Details</h1>
            <p class=" italic">Customer inquiry information</p>
        </div>
        <div class="bg-primary/25 px-3.5 py-1.5 backdrop-blur-sm rounded-xs">
            <span class="text-primary font-medium">ID: #{{ $contact->id }}</span>
        </div>
    </div>

    @foreach (['success', 'error', 'info', 'warning'] as $msg)
    @if (session()->has($msg))
    <x-common.flash-message :type="$msg" :message="session($msg)" />
    @endif
    @endforeach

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
                        <span class="">{{ $contact->first_name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Last Name:</span>
                        <span class="">{{ $contact->last_name }}</span>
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
                        <span class="">{{ $contact->email }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-base font-medium">Phone:</span>
                        <span class="">{{ $contact->phone ?? 'Not provided' }}</span>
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
            <p class="">{{ $contact->subject }}</p>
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
            <p class="whitespace-pre-wrap">{{ $contact->message }}</p>
        </div>

        <div class="p-5 flex-between rounded-xs border-0.25">
            <span class="text-base font-medium">Received:</span>
            <span class="">{{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>

        {{-- REPLY FORM SECTION (Hidden by default) --}}
        @if ($showReplyForm)
        <div class="p-5 space-y-4 rounded-xs border-0.25 bg-surface border-primary/30">
            <h3 class="h6 font-semibold text-primary">Compose Reply</h3>

            <div>
                <label class="block text-sm font-medium mb-1">To:</label>
                <div class="p-2 bg-background rounded-xs border-0.25 text-sm">
                    {{ $contact->email }}
                </div>
            </div>

            {{-- Subject --}}
            <div>
                <label class="block text-sm font-medium mb-1">Subject</label>
                <input type="text" wire:model.live="reply_subject"
                    class="w-full p-2 rounded-xs border-0.25 bg-background focus:outline-none focus:border-primary">
                @error('reply_subject') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            {{-- Message --}}
            <div>
                <label class="block text-sm font-medium mb-1">Message</label>
                <textarea wire:model.live="reply_message" rows="5"
                    class="w-full p-2 rounded-xs border-0.25 bg-background focus:outline-none focus:border-primary"
                    placeholder="Type your reply here..."></textarea>
                @error('reply_message') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            {{-- Reply Actions --}}
            <div class="flex gap-3 justify-end pt-2">
                <button wire:click="toggleReplyForm"
                    class="px-4 py-2 text-sm text-secondary hover:text-text_primary transition-colors">
                    Cancel
                </button>
                <button wire:click="sendReply" class="px-5 py-2 btn-primary text-sm flex items-center gap-2">
                    <span>Send Reply</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </button>
            </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4 justify-center">

            {{-- External Mailto Button (Fallback) --}}
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ urlencode($contact->subject) }}"
                class="px-5 py-2.5 inline-flex items-center border-0.25 rounded-xs hover:bg-surface transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                Open Email Client
            </a>

            {{-- In-App Reply Button --}}
            <button wire:click="toggleReplyForm"
                class="{{ $showReplyForm ? 'bg-secondary text-white' : 'btn-primary' }} px-5 py-2.5 inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                </svg>
                {{ $showReplyForm ? 'Close Reply Form' : 'Send Reply (In-App)' }}
            </button>

            <!-- Call Button (if phone exists) -->
            @if ($contact->phone)
            <a href="tel:{{ $contact->phone }}"
                class="px-5 py-2.5 inline-flex items-center border-0.25 rounded-xs hover:bg-surface transition-colors">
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
</section>