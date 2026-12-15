<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Inventory') }}</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <style>
        *{box-sizing:border-box}
        html,body{height:100%;margin:0}
        body{font-family:'Inter',ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;background:#0a0d0b;color:#fff}
        .wrap{min-height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:32px 20px;text-align:center}
        .tag{margin:16px 0 40px;color:#8aa093;font-size:15px}
        .actions{width:100%;max-width:360px;display:flex;flex-direction:column;gap:12px}
        .pill,.actions form button{display:block;width:100%;height:46px;line-height:44px;text-align:center;border-radius:9999px;
            border:1px solid #2a3a30;background:transparent;color:#fff;font:inherit;font-size:16px;font-weight:500;text-decoration:none;cursor:pointer;
            transition:background .15s,border-color .15s}
        .pill:hover,.actions form button:hover{border-color:#22c55e;background:rgba(34,197,94,.08)}
        .pill.primary{background:#22c55e;border-color:#22c55e;color:#04130a;font-weight:700}
        .pill.primary:hover{background:#4ade80;border-color:#4ade80}
        .who{margin-top:4px;font-size:13px;color:#7f9686}
        .foot{position:fixed;bottom:16px;left:0;right:0;font-size:12px;color:#5d7364}
    </style>
</head>
<body>
<div class="wrap">
    @include('partials.brand')
    <p class="tag">Simple and secure inventory management</p>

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
        @endauth
    </div>

    <div class="foot">&copy; {{ date('Y') }} Inventory Management System</div>
</div>
</body>
</html>
