<?php

namespace App\Support;

use App\Mail\Notice;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * 6-digit email codes for verifying a new account ("verify") and for 2-step sign-in ("login").
 * Only a hash is stored; a code expires after 10 minutes or 5 wrong tries.
 */
class OneTimeCode
{
    public const TTL_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    public const RESEND_SECONDS = 60;

    /** Seconds the user must still wait before another code can be sent (0 = can send now). */
    public static function cooldown(User $user): int
    {
        if (! $user->otp_sent_at) {
            return 0;
        }

        return max(0, self::RESEND_SECONDS - (int) $user->otp_sent_at->diffInSeconds(now()));
    }

    public static function send(User $user, string $purpose): bool
    {
        if (self::cooldown($user) > 0 && $user->otp_purpose === $purpose) {
            return false;
        }
        $code = (string) random_int(100000, 999999);
        $user->forceFill([
            'otp_hash' => Hash::make($code),
            'otp_purpose' => $purpose,
            'otp_expires_at' => now()->addMinutes(self::TTL_MINUTES),
            'otp_sent_at' => now(),
            'otp_attempts' => 0,
        ])->save();

        [$kind, $heading, $intro, $ignore] = match ($purpose) {
            'verify' => ['verification', 'Verify your email address', 'enter this code to verify your email and activate your account:', '.'],
            'reset' => ['password reset', 'Reset your password', 'enter this code to set a new password for your account:', '; your password will not change.'],
            default => ['sign-in', 'Your sign-in code', 'someone (hopefully you) is signing in to your account. Enter this code to continue:', ' — but consider changing your password.'],
        };
        Mailer::send($user->email, new Notice(
            subjectLine: $code.' is your '.setting('site_name').' '.$kind.' code',
            heading: $heading,
            lines: [
                'Hi '.$user->name.', '.$intro,
                'The code expires in '.self::TTL_MINUTES.' minutes. If you did not request it, you can ignore this email'.$ignore,
            ],
            replyToAddress: setting('support_email') ?: null,
            code: $code,
        ));

        return true;
    }

    /** Returns null on success, or an error message. */
    public static function check(User $user, string $purpose, string $code): ?string
    {
        if ($user->otp_purpose !== $purpose || ! $user->otp_hash || ! $user->otp_expires_at) {
            return 'Please request a new code.';
        }
        if ($user->otp_expires_at->isPast()) {
            return 'This code has expired. Please request a new one.';
        }
        if ($user->otp_attempts >= self::MAX_ATTEMPTS) {
            return 'Too many wrong attempts. Please request a new code.';
        }
        if (! Hash::check(preg_replace('/\D/', '', $code), $user->otp_hash)) {
            $user->increment('otp_attempts');

            return 'That code is not correct. Please check the latest email and try again.';
        }
        $user->forceFill(['otp_hash' => null, 'otp_purpose' => null, 'otp_expires_at' => null, 'otp_attempts' => 0])->save();

        return null;
    }
}
