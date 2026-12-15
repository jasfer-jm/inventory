@php
    $routeName = optional(request()->route())->getName();
    $titles = [
        'login' => ['Sign in', 'Enter your email and password to continue.'],
        'register' => ['Create account', 'Register to manage your own inventory items.'],
        'password.request' => ['Forgot password', 'We will help you reset it.'],
        'password.reset' => ['Reset password', 'Choose a strong new password.'],
        'password.confirm' => ['Confirm password', 'Please confirm your password to continue.'],
        'verification.notice' => ['Verify email', 'Check your inbox for the verification link.'],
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
        .auth-wrap{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 16px}
        .auth-card{width:100%;max-width:400px;background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:28px}
        .auth-card h2{margin:0 0 4px;font-size:22px;font-weight:700;color:#fff}
        .auth-card .sub{margin:0 0 20px;font-size:14px;color:var(--muted)}
        .auth-foot{margin-top:20px;font-size:12px;color:var(--muted)}
    </style>
</head>
<body class="antialiased">
<div class="auth-wrap">
    <a href="/" style="text-decoration:none;margin-bottom:24px;">@include('partials.brand')</a>

    <div class="auth-card">
        @if ($heading)
            <h2>{{ $heading[0] }}</h2>
            <p class="sub">{{ $heading[1] }}</p>
        @endif

        {{ $slot }}
    </div>

    <div class="auth-foot">&copy; {{ date('Y') }} Inventory Management System</div>
</div>
</body>
</html>
