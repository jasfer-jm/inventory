<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Inventory') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            color: #fff;
            background:
                radial-gradient(55% 45% at 0% 0%, rgba(165, 55, 85, .85) 0%, rgba(165, 55, 85, 0) 70%),
                radial-gradient(60% 40% at 55% 0%, rgba(22, 85, 160, .9) 0%, rgba(22, 85, 160, 0) 75%),
                radial-gradient(45% 40% at 0% 100%, rgba(60, 15, 55, .9) 0%, rgba(60, 15, 55, 0) 75%),
                #060b14;
            background-attachment: fixed;
        }
        .wrap { min-height: 100%; display: flex; flex-direction: column; align-items: center; padding: 120px 20px 40px; }
        .brand { margin-bottom: 96px; }
        .actions { width: 100%; max-width: 456px; display: flex; flex-direction: column; gap: 24px; }
        .pill, .actions form button {
            display: block; width: 100%; height: 48px; line-height: 46px; text-align: center;
            border-radius: 9999px; border: 1px solid rgba(255, 255, 255, .38);
            background: transparent; color: #fff; font: inherit; font-size: 20px; font-weight: 500;
            text-decoration: none; cursor: pointer; transition: background .15s, transform .05s;
        }
        .pill:hover, .actions form button:hover { background: rgba(255, 255, 255, .1); }
        .pill:active { transform: scale(.99); }
        .pill.primary { background: #f3f4f6; color: #0b1220; border-color: #f3f4f6; }
        .pill.primary:hover { background: #fff; }
        .who { margin-top: 8px; text-align: center; font-size: 14px; color: rgba(255, 255, 255, .6); }
        .foot { margin-top: auto; padding-top: 40px; font-size: 12px; color: rgba(255, 255, 255, .4); }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">@include('partials.brand')</div>

    <div class="actions">
        @auth
            <a class="pill primary" href="{{ route('items.index') }}">Open inventory</a>

            @if (Auth::user()->isAdmin())
                <a class="pill" href="{{ route('admin.dashboard') }}">Admin dashboard</a>
            @else
                <a class="pill" href="{{ route('profile.edit') }}">My profile</a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>

            <div class="who">Signed in as {{ Auth::user()->name }}</div>
        @else
            <a class="pill primary" href="{{ route('login') }}">Sign in</a>
            <a class="pill" href="{{ route('register') }}">Sign up</a>
            <a class="pill" href="{{ route('password.request') }}">Forgot password</a>
        @endauth
    </div>

    <div class="foot">&copy; {{ date('Y') }} Inventory System</div>
</div>
</body>
</html>
