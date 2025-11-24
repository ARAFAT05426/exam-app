<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public string $password = '';

    /**
     * Confirm the current user's password.
     */
    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (
            !Auth::guard('web')->validate([
                'email' => Auth::user()->email,
                'password' => $this->password,
            ])
        ) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('user.dashboard.index', absolute: false), navigate: true);
    }
};
?>

<main>
    <x-common.breadcrumb :title="'Confirm Password'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Security Check']]" />

    <section class="bg-gray-50 py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="bg-background w-full max-w-md p-8 md:p-12 space-y-3.5 border-0.25" wire:submit="confirmPassword">

                <!-- Info Text -->
                <p class=" text-center">
                    {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                </p>

                <!-- Password -->
                <x-fields.password-field model="password" name="password" label="{{ __('Password') }}"
                    placeholder="{{ __('Enter your password') }}" required autocomplete="current-password"
                    :error="$errors->first('password')" />

                <!-- Submit -->
                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary py-2 px-4">
                        {{ __('Confirm') }}
                    </button>
                </div>
            </form>
        </div>
    </section>
</main>
