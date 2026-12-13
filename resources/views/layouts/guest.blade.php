<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Inventory') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            color: #fff;
            background:
                radial-gradient(55% 45% at 0% 0%, rgba(165, 55, 85, .85) 0%, rgba(165, 55, 85, 0) 70%),
                radial-gradient(60% 40% at 55% 0%, rgba(22, 85, 160, .9) 0%, rgba(22, 85, 160, 0) 75%),
                radial-gradient(45% 40% at 0% 100%, rgba(60, 15, 55, .9) 0%, rgba(60, 15, 55, 0) 75%),
                #060b14;
            background-attachment: fixed;
        }
        /* Dark glass card + forced dark form styling (works with or without OS dark mode) */
        .auth-card { background: rgba(255, 255, 255, .06); border: 1px solid rgba(255, 255, 255, .16);
                     border-radius: 20px; backdrop-filter: blur(8px); }
        .auth-card :is(p, div, span, label) { color: #cbd5e1; }
        .auth-card .text-green-600 { color: #86efac; }
        .auth-card .text-red-600 { color: #fca5a5; }
        .auth-card input:not([type=checkbox]) { background: #0b1220; color: #fff; border-color: #334155; border-radius: 10px; }
        .auth-card input:focus { border-color: #60a5fa; --tw-ring-color: #60a5fa; }
        .auth-card a { color: #93c5fd; }
        .auth-card button[type=submit] { background: #f3f4f6; color: #0b1220; border-radius: 9999px;
                                         padding: 12px 22px; font-weight: 600; }
        .auth-card button[type=submit]:hover { background: #fff; }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
        <a href="/" style="margin-bottom:28px;text-decoration:none;">
            @include('partials.brand')
        </a>

        <div class="auth-card w-full sm:max-w-md px-6 py-6">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
