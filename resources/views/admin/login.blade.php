<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin console · {{ setting('site_name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin-login">
    <div class="console">
        <div class="console-brand">
            <span class="brand-mark"><x-icon name="logo" /></span>
            <div><strong>{{ setting('site_name') }}</strong><small>Admin console</small></div>
        </div>
        <div class="console-card">
            <span class="console-lock"><x-icon name="shield" /></span>
            <h1>Administrator sign in</h1>
            <p>Restricted area. Access is logged and limited to authorised staff.</p>
            @if (session('status'))<div class="alert alert-success"><x-icon name="check-circle" /> <span>{{ session('status') }}</span></div>@endif
            <form method="POST" action="{{ admin_url('login') }}" class="form-grid" style="grid-template-columns:1fr">
                @csrf
                <div class="field"><label for="email">Admin email</label><div class="input-icon"><x-icon name="mail" /><input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required autofocus autocomplete="username"></div>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field">
                    <div style="display:flex;justify-content:space-between;align-items:baseline"><label for="password">Password</label><a href="{{ route('password.request') }}" class="small">Forgot password?</a></div>
                    <div class="input-icon"><x-icon name="key" /><input id="password" type="password" name="password" class="input" required autocomplete="current-password"><button type="button" class="pw-toggle" data-pw-toggle aria-label="Show password"><x-icon name="eye" /></button></div>
                </div>
                <label class="check"><input type="checkbox" name="remember" value="1"> Remember this device</label>
                <button class="btn btn-primary btn-lg btn-block" type="submit">Sign in to console <x-icon name="arrow-right" class="icon icon-arrow" /></button>
            </form>
        </div>
        <p class="console-foot"><x-icon name="lock" /> Secured connection · {{ date('Y') }} {{ setting('legal_name') ?: setting('site_name') }}</p>
    </div>
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
