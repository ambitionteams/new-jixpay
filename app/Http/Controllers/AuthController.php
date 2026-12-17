<?php

namespace App\Http\Controllers;

use App\Support\Notify;
use App\Support\OneTimeCode;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public const GSTIN = '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/';

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showAdminLogin()
    {
        return view('admin.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $user = $this->checkCredentials($request);

        return $this->continueLogin($request, $user, false);
    }

    public function adminLogin(Request $request)
    {
        $user = $this->checkCredentials($request);
        if (! $user->is_admin) {
            throw ValidationException::withMessages(['email' => 'This account does not have administrator access.']);
        }

        return $this->continueLogin($request, $user, true);
    }

    /** Validates email + password without signing in yet. */
    private function checkCredentials(Request $request): User
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', $credentials['email'])->first();
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'These credentials do not match our records.']);
        }
        if (! $user->is_active) {
            throw ValidationException::withMessages(['email' => 'This account has been suspended. Please contact support.']);
        }

        return $user;
    }

    /** After a correct password: verify the email first, then the 2-step code, then sign in. */
    private function continueLogin(Request $request, User $user, bool $admin)
    {
        $remember = $request->boolean('remember');
        if (! $user->hasVerifiedEmail() && self::verificationRequired()) {
            return $this->challenge($request, $user, 'verify', $remember, $admin);
        }
        if ($user->two_factor_enabled) {
            return $this->challenge($request, $user, 'login', $remember, $admin);
        }

        return $this->finishLogin($request, $user, $remember, $admin);
    }

    public static function verificationRequired(): bool
    {
        // Without a real mail server (SMTP not saved in Admin → Settings and MAIL_MAILER=log) no code can arrive,
        // so asking for one would lock everyone out, the administrator included.
        return setting('require_email_verification', '1') === '1' && config('mail.default') !== 'log';
    }

    private function challenge(Request $request, User $user, string $purpose, bool $remember, bool $admin)
    {
        $request->session()->put('pending_login', ['id' => $user->id, 'purpose' => $purpose, 'remember' => $remember, 'admin' => $admin]);
        OneTimeCode::send($user, $purpose);

        return redirect($purpose === 'verify' ? '/verify-email' : '/two-factor');
    }

    private function finishLogin(Request $request, User $user, bool $remember, bool $admin)
    {
        $request->session()->forget('pending_login');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended($admin || $user->is_admin ? admin_url() : '/dashboard');
    }

    /** The user waiting for a code, or null if there is none. */
    private function pending(Request $request, string $purpose): ?array
    {
        $p = $request->session()->get('pending_login');

        return ($p && $p['purpose'] === $purpose && User::whereKey($p['id'])->exists()) ? $p : null;
    }

    public function showCode(Request $request)
    {
        $purpose = $request->is('verify-email') ? 'verify' : 'login';
        $p = $this->pending($request, $purpose);
        if (! $p) {
            return redirect('/login')->withErrors(['email' => 'Please sign in again.']);
        }
        $user = User::find($p['id']);

        return view('auth.code', [
            'purpose' => $purpose,
            'email' => $user->email,
            'masked' => preg_replace('/(?<=.).(?=[^@]*@)/', '•', $user->email),
            'cooldown' => OneTimeCode::cooldown($user),
            'admin' => $p['admin'],
        ]);
    }

    public function verifyCode(Request $request)
    {
        $purpose = $request->is('verify-email') ? 'verify' : 'login';
        $p = $this->pending($request, $purpose);
        if (! $p) {
            return redirect('/login')->withErrors(['email' => 'Your session expired. Please sign in again.']);
        }
        $request->validate(['code' => 'required|string|max:12'], ['code.required' => 'Enter the 6-digit code from your email.']);
        $user = User::find($p['id']);
        if ($error = OneTimeCode::check($user, $purpose, (string) $request->input('code'))) {
            throw ValidationException::withMessages(['code' => $error]);
        }

        if ($purpose === 'verify') {
            $user->forceFill(['email_verified_at' => now()])->save();
            $first = (bool) $request->session()->pull('just_registered');
            if ($first) {
                Notify::welcome($user);
            }
            // A verified user with 2-step sign-in still needs that second code.
            if ($user->two_factor_enabled && ! $first) {
                return $this->challenge($request, $user, 'login', $p['remember'], $p['admin']);
            }
            $response = $this->finishLogin($request, $user, $p['remember'], $p['admin']);

            return $response->with('status', $first ? 'Email verified — welcome to '.setting('site_name').'!' : 'Email verified. You are now signed in.');
        }

        return $this->finishLogin($request, $user, $p['remember'], $p['admin']);
    }

    public function resendCode(Request $request)
    {
        $purpose = $request->is('verify-email/resend') ? 'verify' : 'login';
        $p = $this->pending($request, $purpose);
        if (! $p) {
            return redirect('/login');
        }
        $sent = OneTimeCode::send(User::find($p['id']), $purpose);

        return back()->with($sent ? 'status' : 'warning', $sent ? 'A new code has been sent to your email.' : 'Please wait a minute before requesting another code.');
    }
    public function register(Request $request)
    {
        $request->merge(['gstin' => strtoupper(trim((string) $request->input('gstin'))) ?: null, 'account_type' => $request->input('account_type') ?: 'personal']);
        $business = $request->input('account_type') === 'business';
        $data = $request->validate([
            'account_type' => 'required|in:personal,business',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:users,email',
            'phone' => 'required|string|min:8|max:30',
            'company' => [Rule::requiredIf($business), 'nullable', 'string', 'max:150'],
            'gstin' => [Rule::requiredIf($business), 'nullable', 'string', 'size:15', 'regex:'.self::GSTIN],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms' => 'accepted',
        ], [
            'company.required' => 'Please enter your registered business name.',
            'gstin.required' => 'GSTIN is required for a business account. Not GST-registered? Choose a Personal account.',
            'gstin.regex' => 'Enter a valid 15-character GSTIN (e.g. 22AAAAA0000A1Z5).',
            'gstin.size' => 'A GSTIN has exactly 15 characters.',
            'terms.accepted' => 'Please accept the Terms & Conditions and Privacy Policy.',
        ]);
        if (! $business) {
            $data['company'] = null;
            $data['gstin'] = null;
        }
        unset($data['terms']);
        $user = User::create($data);
        if (self::verificationRequired()) {
            $request->session()->put('just_registered', true);

            return $this->challenge($request, $user, 'verify', false, false)
                ->with('status', 'Account created. We have emailed a 6-digit code to '.$user->email.' — enter it to activate your account.');
        }
        $user->forceFill(['email_verified_at' => now()])->save();
        Notify::welcome($user);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard')->with('status', 'Welcome! Your '.($business ? 'business' : 'personal').' account has been created.');
    }

    public function logout(Request $request)
    {
        $wasAdmin = (bool) $request->user()?->is_admin;
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect($wasAdmin ? admin_url('login') : '/');
    }
}
