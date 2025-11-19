<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->string('email');
    }

    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset($this->only('email', 'password', 'password_confirmation', 'token'), function ($user) {
            $user
                ->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])
                ->save();

            event(new PasswordReset($user));
        });

        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));
            return;
        }

        Session::flash('status', __($status));
        $this->redirectRoute('login', navigate: true);
    }
}; ?>


<main>
    <x-common.breadcrumb :title="'Reset Password'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Reset Password']]" />
    <section class="bg-gray-50 py-8 md:py-12 xl:py-16">
        <div class="container flex-center">
            <form class="bg-bg-primary w-full max-w-lg p-8 md:p-12 lg:p-14 space-y-3.5 border-0.25"
                wire:submit="resetPassword">

                <!-- Email -->
                <x-fields.text-field model="email" type="email" name="email" label="{{ __('Email') }}"
                    placeholder="{{ __('Enter your email') }}" required autofocus autocomplete="username"
                    :error="$errors->first('email')" />

                <!-- Password -->
                <x-fields.password-field model="password" name="password" label="{{ __('Password') }}"
                    placeholder="{{ __('Enter your new password') }}" required autocomplete="new-password"
                    :error="$errors->first('password')" />

                <!-- Confirm Password -->
                <x-fields.password-field model="password_confirmation" name="password_confirmation"
                    label="{{ __('Confirm Password') }}" placeholder="{{ __('Re-enter your password') }}" required
                    autocomplete="new-password" :error="$errors->first('password_confirmation')" />

                <!-- Submit -->
                <button type="submit" class="block w-full btn-primary py-2.5">
                    {{ __('Reset Password') }}
                </button>

            </form>
        </div>
    </section>
</main>
