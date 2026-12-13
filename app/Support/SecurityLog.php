<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Psr\Log\LoggerInterface;

/**
 * Central place for the "security" log (storage/logs/security-YYYY-MM-DD.log).
 * Context is JSON-encoded by Monolog, so attacker input cannot forge new log lines.
 */
class SecurityLog
{
    public static function channel(): LoggerInterface
    {
        return Log::build([
            'driver' => 'daily',
            'path' => storage_path('logs/security.log'),
            'level' => 'debug',
            'days' => 30,
        ]);
    }

    public static function warning(string $message, array $context = []): void
    {
        $request = request();

        static::channel()->warning($message, array_merge([
            'ip' => $request->ip(),
            'user_id' => auth()->id(),
            'url' => Str::limit($request->fullUrl(), 200, ''),
            'user_agent' => Str::limit((string) $request->userAgent(), 150, ''),
        ], $context));
    }

    public static function todayFile(): string
    {
        return storage_path('logs/security-'.now()->format('Y-m-d').'.log');
    }

    /**
     * Cheap heuristic for logging only (the REAL protection is
     * parameter binding for SQLi and Blade escaping for XSS).
     */
    public static function looksMalicious(?string $value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        return (bool) preg_match(
            '~(<\s*script|javascript:|onerror\s*=|onload\s*=|\bunion\b.+\bselect\b|\bor\b\s+\d+\s*=\s*\d+|\'\s*or\s*\'|--\s|;\s*drop\b|\.\./|\bsleep\s*\(|/etc/passwd)~i',
            $value
        );
    }
}
