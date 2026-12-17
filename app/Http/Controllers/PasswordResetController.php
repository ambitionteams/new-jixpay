<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\OneTimeCode;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

/**
 * "Forgot password" with a 6-digit code sent by email (same codes as sign-up verification):
 * enter email → enter code + new password on one screen.
 */
class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $email = strtolower(trim((string) $request->validate(['email' => 'required|email|max:190'])['email']));
        $user = User::where('email', $email)->where('is_active', true)->first();
        if ($user) {
            OneTimeCode::send($user, 'reset');
        }
        // Same screen whether or not the account exists, so emails cannot be probed.
        $request->session()->put('password_reset_email', $email);

        return redirect('/reset-password')->with('status', 'If an account exists for '.$email.', we have emailed a 6-digit code to it.');
    }

    public function edit(Request $request)
    {
        $email = $request->session()->get('password_reset_email');
        if (! $email) {
            return redirect('/forgot-password');
        }
        $user = User::where('email', $email)->first();

        return view('auth.reset-password', [
            'masked' => preg_replace('/(?<=.).(?=[^@]*@)/', '•', $email),
            'cooldown' => $user ? OneTimeCode::cooldown($user) : 0,
        ]);
    }

    public function resend(Request $request)
    {
        $email = $request->session()->get('password_reset_email');
        if (! $email) {
            return redirect('/forgot-password');
        }
        $user = User::where('email', $email)->where('is_active', true)->first();
        $sent = ! $user || OneTimeCode::send($user, 'reset');

        return back()->with($sent ? 'status' : 'warning', $sent ? 'A new code has been sent to your email.' : 'Please wait a minute before requesting another code.');
    }

    public function update(Request $request)
    {
        $email = $request->session()->get('password_reset_email');
        if (! $email) {
            return redirect('/forgot-password')->withErrors(['email' => 'Your session expired. Please enter your email again.']);
        }
        $request->validate([
            'code' => 'required|string|max:12',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], ['code.required' => 'Enter the 6-digit code from your email.']);

        $user = User::where('email', $email)->where('is_active', true)->first();
        $error = $user ? OneTimeCode::check($user, 'reset', (string) $request->input('code')) : 'That code is not correct. Please check the latest email and try again.';
        if ($error) {
            throw ValidationException::withMessages(['code' => $error]);
        }

        // The code proves the person owns the mailbox, so the address counts as verified too.
        $user->forceFill([
            'password' => $request->input('password'),
            'remember_token' => Str::random(60),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();
        event(new PasswordReset($user));
        $request->session()->forget('password_reset_email');

        return redirect($user->is_admin ? admin_url('login') : '/login')->with('status', 'Your password has been reset. Please sign in with your new password.');
    }
}
