<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $status = Password::sendResetLink($this->only('email'));

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));
            return;
        }

        $this->reset('email');

        session()->flash('success', __($status));
    }
}; ?>

<main>
    <x-common.breadcrumb :title="'Forgot Password'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Password Reset']]" />
    <div class="container">
        @foreach (['success', 'error', 'info', 'warning'] as $msg)
            @if (session()->has($msg))
                <x-common.flash-message :type="$msg" :message="session($msg)" />
            @endif
        @endforeach
    </div>
    <section class="bg-gray-50 py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="bg-light w-full max-w-lg p-8 md:p-12 lg:p-14 space-y-3.5 border-0.25"
                wire:submit="sendPasswordResetLink">

                <!-- Email Address -->
                <x-fields.text-field model="email" type="email" name="email" label="{{ __('Email') }}"
                    placeholder="{{ __('Enter your email') }}" required autofocus :error="$errors->first('email')" />

                <button type="submit" class="block w-full btn-primary py-2.5">
                    {{ __('Email Reset Link') }}
                </button>

                <span class="block mt-1.5 text-center text-xs">
                    Remember your password?
                    <a class="underline hover:text-primary" href="{{ route('login') }}" wire:navigate>
                        {{ __('Back to login') }}
                    </a>
                </span>
            </form>
        </div>
    </section>
</main>
