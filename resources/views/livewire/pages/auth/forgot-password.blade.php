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
            // Vervang de standaard "please wait" tekst door Nederlands
            if ($status === Password::RESET_THROTTLED) {
                $this->addError('email', 'De link is al verzonden.');
            } else {
                $this->addError('email', __($status));
            }
            return;
        }

        $this->reset('email');

        // Succesbericht in het Nederlands
        session()->flash('success', 'We hebben je een link gemaild waarmee je jouw wachtwoord kunt resetten');
    }
}; ?>


<main>
    <div class="container">
        @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
        <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
        @endforeach
    </div>
    <section class="py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="bg-background w-full max-w-lg p-8 md:p-12 lg:p-14 space-y-3.5 border-0.25"
                wire:submit="sendPasswordResetLink">

                <!-- Email Address -->
                <x-fields.text-field model="email" type="email" name="email" label="{{ __('E-mail') }}"
                    placeholder="{{ __('Voer e-mailadres in') }}" required autofocus :error="$errors->first('email')" />

                <button type="submit" wire:loading.attr="disabled"
                    class="block w-full btn-primary py-2.5 flex items-center justify-center gap-2">
                    <span wire:loading.remove>
                        {{ __('Stuur link om wachtwoord opnieuw in te stellen') }}
                    </span>

                    <span wire:loading>
                        Verwerken...
                    </span>
                </button>

                <span class="block mt-1.5 text-center text-xs">
                    Wachtwoord onthouden?
                    <a class="underline hover:text-primary" href="{{ route('login') }}" wire:navigate>
                        {{ __('Terug naar inloggen') }}
                    </a>
                </span>
            </form>
        </div>
    </section>
</main>