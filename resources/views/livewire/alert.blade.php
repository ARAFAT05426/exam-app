<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Reactive;

new class extends Component {
    public string $message = '';
    public string $type = 'success'; // success, error, warning, info
    public bool $show = false;

    public function show(string $message, string $type = 'success'): void
    {
        $this->message = $message;
        $this->type = $type;
        $this->show = true;
    }

    public function close(): void
    {
        $this->show = false;
    }
}; ?>

<div x-cloak x-data="{
    show: false,
    message: 'Test message', // Default test value
    type: 'success',
    timeout: null,
    types: {
        success: { bg: 'bg-green-50', text: 'text-green-800', icon: 'check-circle' },
        error: { bg: 'bg-red-50', text: 'text-red-800', icon: 'x-circle' },
        warning: { bg: 'bg-yellow-50', text: 'text-yellow-800', icon: 'exclamation-circle' },
        info: { bg: 'bg-blue-50', text: 'text-blue-800', icon: 'information-circle' }
    },
    trigger(e) {
        const detail = Array.isArray(e.detail) ? e.detail[0] : e.detail;
        this.message = detail.message || 'No message provided';
        this.type = detail.type || 'success';
        this.show = true;

        clearTimeout(this.timeout);
        this.timeout = setTimeout(() => this.show = false, 3500);
    }
}" @alert.window="trigger" x-show="show"
    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-full"
    x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full"
    class="fixed top-0 md:top-3.5 right-0 md:right-3.5 px-5 py-2.5 max-w-full md:max-w-sm w-full rounded-xs z-9999 border-0.25"
    :class="types[type].bg">
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <svg class="size-8" :class="types[type].text" viewBox="0 0 20 20" fill="currentColor">
                <path x-show="type === 'success'" fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
                <path x-show="type === 'error'" fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                    clip-rule="evenodd" />
                <path x-show="type === 'info'" fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z"
                    clip-rule="evenodd" />
                <path x-show="type === 'warning'" fill-rule="evenodd"
                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                    clip-rule="evenodd" />
            </svg>
        </div>
        <div class="ml-1.5 flex-1">
            <p class="text-sm font-medium line-clamp-1" :class="types[type].text" x-text="message"></p>
        </div>
        <div class="ml-2.5">
            <button @click="show = false" :class="types[type].text" class="inline-flex focus:outline-none">
                <span class="sr-only">Close</span>
                <span class="scale-95">
                    ✕
                </span>
            </button>
        </div>
    </div>
</div>
