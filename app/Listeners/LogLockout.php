<?php

namespace App\Listeners;

use App\Support\SecurityLog;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Str;

class LogLockout
{
    public function handle(Lockout $event): void
    {
        SecurityLog::warning('Login rate limit hit (possible brute force)', [
            'email' => Str::limit((string) $event->request->input('email'), 100, ''),
        ]);
    }
}
