<?php

use Illuminate\Support\Facades\Session;
use App\Livewire\Forms\LoginForm;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public LoginForm $form;

    public function mount()
    {
        $url = request()->query('intended');

        if ($url && !str_contains($url, 'login') && !str_contains($url, 'register')) {
            Session::put('auth.intended', $url);
        }
    }

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $intended = Session::pull('auth.intended');

        $redirectTo = $intended ?: route('user.dashboard.index', absolute: false);

        $this->redirect($redirectTo, navigate: true);
    }
}; ?>

<main>
    <x-common.breadcrumb :title="'Login'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Sign In']]" />
    <section class="bg-gray-50 py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="bg-background w-full max-w-lg p-8 md:p-12 lg:p-14 space-y-3.5 border-0.25" wire:submit="login">
                <!-- Email Address -->
                <x-fields.text-field model="form.email" type="email" name="email" label="{{ __('Email') }}"
                    placeholder="{{ __('Enter your email') }}" required autofocus autocomplete="username"
                    :error="$errors->get('form.email')[0] ?? null" />

                <!-- Password -->
                <x-fields.password-field model="form.password" name="password" label="{{ __('Password') }}"
                    placeholder="{{ __('Enter your password') }}" required autocomplete="current-password"
                    :error="$errors->get('form.password')[0] ?? null" />

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <label for="remember" class="inline-flex items-center">
                        <input model="form.remember" id="remember" type="checkbox"
                            class="-mt-0.5 rounded-xs bottom-0.5 text-primary focus:ring-0" name="remember">
                        <span class="ms-2 text-sm">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm underline hover:text-primary" href="{{ route('password.request') }}"
                            wire:navigate>
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <button type="submit" class="block w-full btn-primary py-2.5">
                    {{ __('Log in') }}
                </button>

                <span class="block mt-1.5 text-center text-xs">
                    Don't have an account?
                    <a class="underline hover:text-primary" href="{{ route('register') }}" wire:navigate>
                        {{ __('Create one now!') }}
                    </a>
                </span>
            </form>
        </div>
    </section>
</main>
