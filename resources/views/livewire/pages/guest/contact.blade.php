<?php

use Livewire\Volt\Component;
use App\Models\Contact;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

new class extends Component {

    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public ?string $phone = '';
    public string $subject = '';
    public string $message = '';

    public function rules()
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email'],
            'phone'      => ['nullable', 'string', 'max:20'],
            'subject'    => ['required', 'string', 'max:150'],
            'message'    => ['required', 'string', 'max:1000'],
        ];
    }

    public function submit()
    {
        $this->validate();

        // Save contact
        Contact::create([
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'subject'    => $this->subject,
            'message'    => $this->message,
        ]);

        // Get admin email from site settings
        $adminEmail = SiteSetting::value('email');

        // Send raw email safely (no error impact)
        if ($adminEmail) {
            try {
                Mail::raw(
                    "New Contact Message\n\n".
                    "Name: {$this->first_name} {$this->last_name}\n".
                    "Email: {$this->email}\n".
                    "Phone: {$this->phone}\n".
                    "Subject: {$this->subject}\n\n".
                    "Message:\n{$this->message}",
                    function ($mail) use ($adminEmail) {
                        $mail->to($adminEmail)
                             ->subject('New Contact Form Message')
                             ->replyTo($this->email);
                    }
                );
            } catch (\Throwable $e) {
                // Silent fail (no user error)
                Log::error('Contact email failed: '.$e->getMessage());
            }
        }

        $this->reset();

        session()->flash('success', 'Your message has been sent successfully!');
    }
}; ?>

<section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
    <div class="container grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Google Map --}}
        @if (!empty($site_setting->google_maps_embed_url))
        <iframe class="size-full" src="{{ $site_setting->google_maps_embed_url }}" style="border:0;" allowfullscreen=""
            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
        @endif

        {{-- Contact Form --}}
        <form wire:submit.prevent="submit"
            class="{{ empty($site_setting->google_maps_embed_url) ? 'md:col-span-2' : '' }} grid grid-cols-1 md:grid-cols-2 gap-3.5">

            {{-- Voornaam --}}
            <x-fields.text-field name="first_name" label="Voornaam" placeholder="Voer voornaam in" model="first_name"
                :required="true" :error="$errors->first('first_name')" />

            {{-- Achternaam --}}
            <x-fields.text-field name="last_name" label="Achternaam" placeholder="Voer achternaam in"
                model="last_name" :required="true" :error="$errors->first('last_name')" />

            {{-- E-mail --}}
            <x-fields.text-field name="email" label="E-mail" placeholder="Voer e-mailadres in" model="email"
                type="email" :required="true" :error="$errors->first('email')" />

            {{-- Telefoon (optioneel) --}}
            <x-fields.text-field name="phone" label="Telefoon" placeholder="Voer telefoonnummer in (optioneel)"
                model="phone" type="tel" :error="$errors->first('phone')" />

            {{-- Onderwerp --}}
            <x-fields.text-field class="md:col-span-2" name="subject" label="Onderwerp"
                placeholder="Voer het onderwerp in" model="subject" :required="true"
                :error="$errors->first('subject')" />

            {{-- Bericht --}}
            <x-fields.textarea-field class="md:col-span-2" name="message" label="Bericht"
                placeholder="Voer tekst in..." model="message" rows="8" :required="true"
                :error="$errors->first('message')" />

            {{-- Verzenden --}}
            <div class="md:col-span-2 flex justify-end">
                <button class="w-full btn-primary py-3.5" type="submit">
                    Bericht verzenden
                </button>
            </div>
        </form>


    </div>
</section>