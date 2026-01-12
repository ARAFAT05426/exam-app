<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Auth\Notifications\ResetPassword;

class PasswordResetNotification extends ResetPassword
{
    /**
     * Build the mail message.
     */
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Wachtwoord opnieuw instellen')
            ->greeting('Hallo!')
            ->line('U ontvangt deze e-mail omdat wij een verzoek hebben ontvangen om uw wachtwoord opnieuw in te stellen.')
            ->action('Wachtwoord opnieuw instellen', $url)
            ->line('Deze link verloopt na 60 minuten.')
            ->line('Heeft u geen wachtwoordreset aangevraagd? Dan is geen verdere actie nodig.');
    }
}
