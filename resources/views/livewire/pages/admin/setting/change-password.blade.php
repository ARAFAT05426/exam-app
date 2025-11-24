<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

new class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'min:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function update()
    {
        $this->validate();

        $user = auth()->user();

        if (!Hash::check($this->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($this->password),
        ]);

        session()->flash('success', 'Password updated successfully!');

        $this->reset(['current_password', 'password', 'password_confirmation']);
    }
};
?>

<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message timeout="1500" :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    <form wire:submit.prevent="update">
        <x-common.widget class="bg-background pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-open_Sans">Change Password</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 gap-3.5">
                <x-fields.password-field name="current_password" label="Current Password" type="password"
                    model="current_password" :required="true" :error="$errors->first('current_password')" />

                <x-fields.password-field name="password" label="New Password" type="password" model="password"
                    :required="true" :error="$errors->first('password')" />

                <x-fields.password-field name="password_confirmation" label="Confirm Password" type="password"
                    model="password_confirmation" :required="true" />
            </div>
        </x-common.widget>

        <button type="submit" class="w-full btn-primary px-5 py-2.5">
            Update Password
        </button>
    </form>
</section>
