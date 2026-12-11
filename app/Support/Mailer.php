<?php

namespace App\Support;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class Mailer
{
    /**
     * Sends without ever breaking the request that triggered it (payment, sign-up, enquiry).
     * Failures are logged to storage/logs/laravel.log.
     */
    public static function send(?string $to, Mailable $mail): bool
    {
        if (! $to || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        try {
            Mail::to($to)->send($mail);

            return true;
        } catch (Throwable $e) {
            Log::warning('Email could not be sent', ['to' => $to, 'subject' => $mail->subject ?? null, 'error' => $e->getMessage()]);

            return false;
        }
    }

    /** Alerts go to the support email from Settings, if alerts are switched on. */
    public static function admin(Mailable $mail): bool
    {
        return setting('mail_admin_alerts') === '1' && self::send(setting('support_email'), $mail);
    }
}
