@php
    $routeName = optional(request()->route())->getName();
    $titles = [
        'login' => ['Sign in to your account', 'Use your registered email and password.'],
        'register' => ['Create your account', 'Register as a standard user to manage your own items.'],
        'password.request' => ['Forgot your password?', 'We will help you reset it.'],
        'password.reset' => ['Reset password', 'Choose a strong new password.'],
        'password.confirm' => ['Confirm password', 'Please confirm your password to continue.'],
        'verification.notice' => ['Verify your email', 'Check your inbox for the verification link.'],
    ];
    $heading = $titles[$routeName] ?? null;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Inventory') }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme')

    <style>
        .auth-grid{min-height:100vh;display:grid;grid-template-columns:1.1fr 1fr}
        .auth-hero{padding:56px 64px;display:flex;flex-direction:column;justify-content:space-between;
            background:radial-gradient(70% 55% at 15% 8%,rgba(34,197,94,.24),transparent 70%),linear-gradient(165deg,#07120b,#030504);
            border-right:1px solid var(--border)}
        .auth-hero h1{font-size:40px;line-height:1.12;font-weight:700;letter-spacing:-.02em;margin:0 0 16px;color:#fff}
        .auth-hero h1 span{color:#4ade80}
        .auth-hero p{margin:0 0 28px;color:var(--soft);font-size:16px;max-width:460px;line-height:1.6}
        .feat{list-style:none;margin:0;padding:0;display:grid;gap:14px}
        .feat li{display:flex;align-items:center;gap:12px;color:var(--soft);font-size:15px}
        .feat i{flex:none;width:22px;height:22px;border-radius:9999px;background:rgba(34,197,94,.16);color:#4ade80;display:grid;place-items:center;font-style:normal;font-size:13px;font-weight:700}
        .auth-main{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 20px;
            background:radial-gradient(50% 40% at 80% 0%,rgba(34,197,94,.08),transparent 70%),var(--bg)}
        .auth-card{width:100%;max-width:440px;background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:32px;
            box-shadow:0 20px 60px rgba(0,0,0,.5)}
        .auth-card h2{margin:0 0 4px;font-size:24px;font-weight:700;color:#fff}
        .auth-card .sub{margin:0 0 22px;font-size:14px;color:var(--muted)}
        .mobile-brand{display:none;margin-bottom:24px}
        .auth-note{margin-top:20px;font-size:12px;color:var(--muted);text-align:center}
        @media (max-width:900px){
            .auth-grid{grid-template-columns:1fr}
            .auth-hero{display:none}
            .mobile-brand{display:block}
        }
    </style>
</head>
<body class="antialiased">
<div class="auth-grid">
    <aside class="auth-hero">
        <a href="/" style="text-decoration:none;">@include('partials.brand')</a>

        <div>
            <h1>Track every item.<br><span>Protect every record.</span></h1>
            <p>A secure inventory system with role-based access, ownership checks and activity logging, built with Laravel.</p>
            <ul class="feat">
                <li><i>&#10003;</i> Role-based access for admins and users</li>
                <li><i>&#10003;</i> Search, filter and manage your own records</li>
                <li><i>&#10003;</i> Validated file uploads on a private disk</li>
                <li><i>&#10003;</i> Security events recorded in an audit log</li>
            </ul>
        </div>

        <div style="font-size:12px;color:var(--muted);">&copy; {{ date('Y') }} Inventory Management System</div>
    </aside>

    <main class="auth-main">
        <a href="/" class="mobile-brand" style="text-decoration:none;">@include('partials.brand', ['compact' => true])</a>

        <div class="auth-card">
            @if ($heading)
                <h2>{{ $heading[0] }}</h2>
                <p class="sub">{{ $heading[1] }}</p>
            @endif

            {{ $slot }}
        </div>

        <div class="auth-note">Protected by CSRF tokens, rate limiting and activity logging.</div>
    </main>
</div>
</body>
</html>
