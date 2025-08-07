<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<main>
    <x-breadcrumb :title="'Register'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Sign Up']]" />
    <section class="py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="w-full max-w-md p-8 space-y-3.5 border-0.25" wire:submit="register">
                <!-- Name -->
                <x-fields.text-field model="name" name="name" label="{{ __('Name') }}"
                    placeholder="{{ __('Enter your name') }}" required autofocus autocomplete="name" :error="$errors->first('name')" />

                <!-- Email Address -->
                <x-fields.text-field model="email" name="email" type="email" label="{{ __('Email') }}"
                    placeholder="{{ __('Enter your email') }}" required autocomplete="username" :error="$errors->first('email')" />

                <!-- Password -->
                <x-fields.password-field model="password" name="password" type="password" label="{{ __('Password') }}"
                    placeholder="{{ __('Enter password') }}" required autocomplete="new-password" :error="$errors->first('password')" />

                <!-- Confirm Password -->
                <x-fields.password-field model="password_confirmation" name="password_confirmation" type="password"
                    label="{{ __('Confirm Password') }}" placeholder="{{ __('Confirm your password') }}" required
                    autocomplete="new-password" :error="$errors->first('password_confirmation')" />

                <button type="submit" class="block w-full btn-primary py-2.5">
                    {{ __('Register') }}
                </button>

                <span class="block mt-1.5 text-center text-xs">
                    Already have an account?
                    <a class="underline hover:text-primary" href="{{ route('login') }}" wire:navigate>
                        {{ __('Sign in Now!') }}
                    </a>
                </span>
            </form>
        </div>
    </section>
</main>
