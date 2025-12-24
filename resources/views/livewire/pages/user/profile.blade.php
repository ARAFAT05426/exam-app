<?php

use Livewire\Volt\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

new class extends Component {
    public $user;

    // Profielvelden
    public $name;
    public $email;
    public $phone;
    public $address;
    public $city;
    public $state;
    public $postal_code;
    public $current_password;
    public $password;
    public $password_confirmation;

    public function mount()
    {
        $this->user = auth()->user();

        if (!$this->user) {
            abort(403, 'Gebruiker niet geauthenticeerd.');
        }

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phone = $this->user->phone;
        $this->address = $this->user->address;
        $this->city = $this->user->city;
        $this->state = $this->user->state;
        $this->postal_code = $this->user->postal_code;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:password|string',
            'password' => 'nullable|string|min:6|confirmed',
        ];
    }

    public function save()
    {
        $this->validate();

        // Controleer huidig wachtwoord bij wijziging
        if ($this->password) {
            if (!Hash::check($this->current_password, $this->user->password)) {
                $this->addError('current_password', 'Huidig wachtwoord is onjuist.');
                return;
            }
        }

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'password' => $this->password ? Hash::make($this->password) : $this->user->password,
        ]);

        session()->flash('success', 'Profiel succesvol bijgewerkt!');
        $this->reset(['current_password', 'password', 'password_confirmation']);
    }
};
?>

<section>
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
    @if (session()->has($msg))
    <x-common.flash-message :type="$msg" :message="session($msg)" />
    @endif
    @endforeach

    <form wire:submit.prevent="save" enctype="multipart/form-data">

        {{-- Persoonlijke info --}}
        <x-common.widget class="bg-background pb-5 mb-3.5 border-0.25">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Persoonlijke info</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.text-field name="name" label="Naam" model="name" :required="true"
                    :error="$errors->first('name')" />

                <x-fields.text-field name="email" label="E-mail" model="email" :required="true"
                    :error="$errors->first('email')" />

                <x-fields.text-field name="phone" label="Telefoon" model="phone" :error="$errors->first('phone')" />

                <x-fields.text-field name="city" label="Stad" model="city" :error="$errors->first('city')" />

                <x-fields.text-field name="address" label="Adres" model="address" :error="$errors->first('address')" />

                <x-fields.text-field name="postal_code" label="Postcode" model="postal_code"
                    :error="$errors->first('postal_code')" />

            </div>
        </x-common.widget>

        {{-- Wachtwoord wijzigen --}}
        <x-common.widget class="bg-background pb-5 mb-3.5 border-0.25">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Wachtwoord wijzigen</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.password-field type="password" name="current_password" label="Huidig wachtwoord"
                    model="current_password" :error="$errors->first('current_password')" />

                <x-fields.password-field type="password" name="password" label="Nieuw wachtwoord" model="password"
                    :error="$errors->first('password')" />

                <x-fields.password-field type="password" name="password_confirmation" label="Bevestig wachtwoord"
                    model="password_confirmation" :error="$errors->first('password_confirmation')" />
            </div>
        </x-common.widget>

        {{-- Opslaan --}}
        <button type="submit" class="w-full btn-primary px-5 py-3.5">
            Profiel opslaan
        </button>
    </form>
</section>