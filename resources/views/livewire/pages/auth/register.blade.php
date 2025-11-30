<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public string $email = '';
    public string $password = '';

    public function mount()
    {
        $url = request()->query('intended');

        if ($url && !str_contains($url, ['login', 'register'])) {
            Session::put('auth.intended', $url);
        }
    }

    public function login(): void
    {
        $validated = $this->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($validated, true)) {
            $this->addError('email', 'Invalid credentials.');
            return;
        }

        Session::regenerate();

        $intended = Session::pull('auth.intended');

        $redirectTo = $intended ?: route('user.dashboard.index', absolute: false);

        $this->redirect($redirectTo, navigate: true);
    }
}; ?>

<main>
    <x-common.breadcrumb :title="'Register'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Sign Up']]" />
    <section class="bg-gray-50 py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="bg-background w-full max-w-lg p-8 md:p-12 lg:p-14 space-y-3.5 border-0.25"
                wire:submit="register">
                <!-- Name -->
                <x-fields.text-field model="name" name="name" label="{{ __('Name') }}"
                    placeholder="{{ __('Enter your name') }}" required autofocus autocomplete="name" :error="$errors->first('name')" />
                <!-- Email Address --> <x-fields.text-field model="email" name="email" type="email"
                    label="{{ __('Email') }}" placeholder="{{ __('Enter your email') }}" required
                    autocomplete="username" :error="$errors->first('email')" /> <!-- Password --> <x-fields.password-field
                    model="password" name="password" type="password" label="{{ __('Password') }}"
                    placeholder="{{ __('Enter password') }}" required autocomplete="new-password" :error="$errors->first('password')" />
                <!-- Confirm Password --> <x-fields.password-field model="password_confirmation"
                    name="password_confirmation" type="password" label="{{ __('Confirm Password') }}"
                    placeholder="{{ __('Confirm your password') }}" required autocomplete="new-password"
                    :error="$errors->first('password_confirmation')" /> <button type="submit" class="block w-full btn-primary py-2.5">
                    {{ __('Register') }} </button> <span class="block mt-1.5 text-center text-xs"> Already have an
                    account? <a class="underline hover:text-primary" href="{{ route('login') }}" wire:navigate>
                        {{ __('Sign in Now!') }} </a> </span>
            </form>
        </div>
    </section>
</main>
