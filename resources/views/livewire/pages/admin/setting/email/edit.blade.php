<?php

use App\Models\EmailSetting;
use Livewire\Volt\Component;

new class extends Component {
    public ?EmailSetting $emailSetting = null;

    public string $mail_mailer = '';
    public string $mail_host = '';
    public int $mail_port = 587;
    public string $mail_username = '';
    public string $mail_password = '';
    public ?string $mail_encryption = null;
    public string $mail_from_address = '';
    public string $mail_from_name = '';

    public ?string $test_email = null;

    public function mount()
    {
        $this->emailSetting = EmailSetting::firstOrCreate();

        $this->mail_mailer = $this->emailSetting->mail_mailer;
        $this->mail_host = $this->emailSetting->mail_host;
        $this->mail_port = $this->emailSetting->mail_port;
        $this->mail_username = $this->emailSetting->mail_username;
        $this->mail_password = $this->emailSetting->mail_password;
        $this->mail_encryption = $this->emailSetting->mail_encryption;
        $this->mail_from_address = $this->emailSetting->mail_from_address;
        $this->mail_from_name = $this->emailSetting->mail_from_name;
    }

    protected function rules(): array
    {
        return [
            'mail_mailer' => ['required', 'string'],
            'mail_host' => ['required', 'string'],
            'mail_port' => ['required', 'integer'],
            'mail_username' => ['required', 'string'],
            'mail_password' => ['required', 'string'],
            'mail_encryption' => ['nullable', 'string'],
            'mail_from_address' => ['required', 'email'],
            'mail_from_name' => ['required', 'string'],
        ];
    }

    public function update()
    {
        try {
            $validated = $this->validate();

            $this->emailSetting->update($validated);

            // Update cache
            Cache::forget('email_settings');
            Cache::rememberForever('email_settings', fn() => EmailSetting::firstOrCreate());

            return redirect()->back()->with('success', 'Email settings updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please fix the validation errors and try again.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Failed to update email settings', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Failed to update email settings. Please try again.',
            ]);
        }
    }

    public function test()
    {
        try {
            $validated = $this->validate([
                'test_email' => ['required', 'email'],
            ]);

            \Log::info('Mail config at send time', config('mail.mailers.smtp'));

            \Mail::raw('This is a test email from your system.', function ($message) use ($validated) {
                $message->to($validated['test_email'])->subject('Test Email');
            });

            $this->dispatch('alert', [
                'type' => 'success',
                'message' => 'Test email sent successfully!',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('alert', [
                'type' => 'warning',
                'message' => 'Please provide a valid email address.',
            ]);
            throw $e;
        } catch (\Throwable $e) {
            \Log::error('Failed to send test email', [
                'email' => $this->test_email ?? 'null',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Failed to send test email. Please check your mail configuration.',
            ]);
        }
    }
};
?>


<section>
    @foreach (['success', 'error'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" timeout="1500" />
        @endif
    @endforeach

    {{-- Update Form --}}
    <form wire:submit.prevent="update" class="mb-5">
        <x-common.widget class="bg-bg-primary pb-5 mb-3.5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Email Settings</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5 grid grid-cols-1 md:grid-cols-2 gap-3.5">
                <x-fields.select-field name="mail_mailer" label="Mailer" model="mail_mailer" :value="$mail_mailer"
                    :required="true" :options="[
                        ['value' => 'smtp', 'label' => 'SMTP'],
                        ['value' => 'sendmail', 'label' => 'Sendmail'],
                        ['value' => 'mail', 'label' => 'Mail'],
                        ['value' => 'log', 'label' => 'Log'],
                    ]" />

                <x-fields.text-field name="mail_host" label="Host" model="mail_host" :required="true" />
                <x-fields.numeric-field name="mail_port" label="Port" model="mail_port" :required="true" />
                <x-fields.text-field name="mail_username" label="Username" model="mail_username" :required="true" />
                <x-fields.password-field name="mail_password" label="Password" model="mail_password" :value="$mail_password"
                    :required="true" />
                <x-fields.select-field name="mail_encryption" label="Encryption" model="mail_encryption"
                    :value="$mail_encryption" :options="[
                        ['value' => 'tls', 'label' => 'TLS'],
                        ['value' => 'ssl', 'label' => 'SSL'],
                        ['value' => '', 'label' => 'None'],
                    ]" />
                <x-fields.text-field name="mail_from_address" label="From Email" model="mail_from_address"
                    :required="true" />
                <x-fields.text-field name="mail_from_name" label="From Name" model="mail_from_name"
                    :required="true" />
            </div>
        </x-common.widget>

        <div class="mt-5 flex justify-end">
            <button type="submit" class="w-full btn-primary px-5 py-2.5">Update Settings</button>
        </div>
    </form>

    {{-- Test Email Form --}}
    <form wire:submit.prevent="test">
        <x-common.widget class="bg-bg-primary pb-5">
            <x-slot name="title">
                <h3 class="px-5 md:px-8 py-3.5 h4 font-montserrat">Send Test Email</h3>
            </x-slot>

            <div class="px-5 md:px-8 py-3.5">
                <x-fields.text-field name="test_email" label="Test Email To" model="test_email" :required="true" />
            </div>
        </x-common.widget>

        <button type="submit" class="mt-5 w-full btn-primary px-5 py-2.5">Send Test Email</button>
    </form>
</section>
