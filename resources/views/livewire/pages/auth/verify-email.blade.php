<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {

    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(
                default: route('user.dashboard.index', absolute: false),
                navigate: true
            );
            return;
        }

        Auth::user()->sendEmailVerificationNotification();
        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<main>
    <section class="py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <div class="w-full max-w-md p-8 space-y-4 border-0.25 text-center">

                <!-- Info Text -->
                <p>
                    {{ __('Bedankt voor uw registratie! Voordat u kunt beginnen, vragen wij u om uw e-mailadres te
                    verifiëren door op de link te klikken die wij zojuist naar u hebben gemaild. Heeft u geen e-mail
                    ontvangen? Dan sturen wij u graag een nieuwe.') }}
                </p>

                <!-- Success Message -->
                @if (session('status') === 'verification-link-sent')
                <div class="text-sm text-green-600">
                    {{ __('Er is een nieuwe verificatielink verzonden naar het e-mailadres dat u tijdens de registratie
                    heeft opgegeven.') }}
                </div>
                @endif

                <div class="flex items-center justify-between pt-4">
                    <button wire:click="sendVerification" type="button" class="btn-primary py-2 px-4">
                        {{ __('Verificatie-e-mail opnieuw verzenden') }}
                    </button>

                    <button wire:click="logout" type="button" class="text-sm underline hover:text-primary">
                        {{ __('Uitloggen') }}
                    </button>
                </div>

            </div>
        </div>
    </section>
</main>