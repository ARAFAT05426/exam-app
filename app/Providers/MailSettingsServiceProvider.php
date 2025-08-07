<?php

namespace App\Providers;

use App\Models\EmailSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class MailSettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (!Schema::hasTable('email_settings')) {
            return;
        }

        $emailSetting = Cache::rememberForever('email_settings', function () {
            return EmailSetting::first();
        });

        if ($emailSetting) {
            Config::set('mail.default', $emailSetting->mail_mailer);
            Config::set('mail.mailers.smtp.host', $emailSetting->mail_host);
            Config::set('mail.mailers.smtp.port', $emailSetting->mail_port);
            Config::set('mail.mailers.smtp.username', $emailSetting->mail_username);
            Config::set('mail.mailers.smtp.password', $emailSetting->mail_password);
            Config::set('mail.mailers.smtp.encryption', $emailSetting->mail_encryption ?? null);
            Config::set('mail.from.address', $emailSetting->mail_from_address);
            Config::set('mail.from.name', $emailSetting->mail_from_name);
        }
    }
}
