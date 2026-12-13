<?php

namespace App\Listeners;

use App\Support\SecurityLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Str;

class LogFailedLogin
{
    public function handle(Failed $event): void
    {
        SecurityLog::warning('Failed login attempt', [
            'email' => Str::limit((string) ($event->credentials['email'] ?? ''), 100, ''),
        ]);
    }
}
