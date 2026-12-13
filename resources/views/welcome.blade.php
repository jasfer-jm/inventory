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
        body{font-family:'Inter',ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;color:#fff;
            background:
                radial-gradient(55% 45% at 50% -5%,rgba(34,197,94,.30) 0%,rgba(34,197,94,0) 70%),
                radial-gradient(40% 35% at 0% 100%,rgba(21,128,61,.22) 0%,rgba(21,128,61,0) 75%),
                radial-gradient(40% 35% at 100% 100%,rgba(21,128,61,.14) 0%,rgba(21,128,61,0) 75%),
                #050806;
            background-attachment:fixed}
        .wrap{min-height:100%;display:flex;flex-direction:column;align-items:center;padding:96px 20px 32px;text-align:center}
        h1{margin:48px 0 12px;font-size:34px;line-height:1.15;font-weight:700;letter-spacing:-.02em}
        h1 span{color:#4ade80}
        .tag{margin:0 0 48px;max-width:520px;color:#9db3a3;font-size:16px;line-height:1.6}
        .actions{width:100%;max-width:456px;display:flex;flex-direction:column;gap:20px}
        .pill,.actions form button{display:block;width:100%;height:50px;line-height:48px;text-align:center;border-radius:9999px;
            border:1px solid rgba(255,255,255,.28);background:rgba(255,255,255,.02);color:#fff;font:inherit;font-size:18px;font-weight:500;
            text-decoration:none;cursor:pointer;transition:background .15s,border-color .15s,transform .05s}
        .pill:hover,.actions form button:hover{background:rgba(34,197,94,.12);border-color:#22c55e}
        .pill:active{transform:scale(.99)}
        .pill.primary{background:#22c55e;border-color:#22c55e;color:#04130a;font-weight:700}
        .pill.primary:hover{background:#4ade80;border-color:#4ade80}
        .who{margin-top:4px;font-size:14px;color:#7f9686}
        .chips{list-style:none;margin:56px 0 0;padding:0;display:flex;flex-wrap:wrap;gap:10px;justify-content:center;max-width:600px}
        .chips li{padding:7px 14px;border-radius:9999px;border:1px solid #1e2b22;background:rgba(13,19,15,.7);font-size:13px;color:#b3c4b8}
        .chips li:before{content:"\2713";color:#4ade80;margin-right:8px;font-weight:700}
        .foot{margin-top:auto;padding-top:48px;font-size:12px;color:#5d7364}
    </style>
</head>
<body>
<div class="wrap">
    @include('partials.brand')

    <h1>Secure inventory management,<br><span>built for your team.</span></h1>
    <p class="tag">Track equipment, manage your records and control access with role-based permissions and activity logging.</p>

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

    <ul class="chips">
        <li>Role-based access</li>
        <li>Ownership checks</li>
        <li>Secure file uploads</li>
        <li>Security logging</li>
    </ul>

    <div class="foot">&copy; {{ date('Y') }} Inventory Management System</div>
</div>
</body>
</html>
