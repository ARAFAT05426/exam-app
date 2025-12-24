<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount()
    {
        $url = request()->query('intended');

        if ($url && !str_contains($url, ['login', 'register'])) {
            Session::put('auth.intended', $url);
        }
    }

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        Auth::login($user);

        Session::regenerate();

        $intended = Session::pull('auth.intended');

        $redirectTo = $intended ?: route('user.dashboard.index', absolute: false);

        $this->redirect($redirectTo, navigate: true);
    }
}; ?>

<main>
    <section class="bg-gray-50 py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="bg-background w-full max-w-lg p-8 md:p-12 lg:p-14 space-y-3.5 border-0.25"
                wire:submit="register">
                <!-- Name -->
                <x-fields.text-field model="name" name="name" label="{{ __('Naam') }}"
                    placeholder="{{ __('Voer uw naam in') }}" required autofocus autocomplete="name"
                    :error="$errors->first('name')" />
                <!-- Email Address -->
                <x-fields.text-field model="email" name="email" type="email" label="{{ __('E-mail') }}"
                    placeholder="{{ __('Voer uw e-mailadres in') }}" required autocomplete="username"
                    :error="$errors->first('email')" /> <!-- Password -->
                <x-fields.password-field model="password" name="password" type="password" label="{{ __('Wachtwoord') }}"
                    placeholder="{{ __('Voer wachtwoord in') }}" required autocomplete="new-password"
                    :error="$errors->first('password')" />
                <!-- Confirm Password -->
                <x-fields.password-field model="password_confirmation" name="password_confirmation" type="password"
                    label="{{ __('Bevestig Wachtwoord') }}" placeholder="{{ __('Bevestig uw wachtwoord') }}" required
                    autocomplete="new-password" :error="$errors->first('password_confirmation')" /> <button
                    type="submit" class="block w-full btn-primary py-2.5">
                    {{ __('Registreren') }} </button> <span class="block mt-1.5 text-center text-xs"> Heeft u al een
                    account? <a class="underline hover:text-primary" href="{{ route('login') }}" wire:navigate>
                        {{ __('Log nu in!') }} </a> </span>
            </form>
        </div>
    </section>
</main>