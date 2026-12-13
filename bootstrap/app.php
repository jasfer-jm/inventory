<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SecurityHeaders;
use App\Support\SecurityLog;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Needed when hosted behind a proxy/load balancer (Render, etc.)
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => EnsureRole::class,
        ]);

        $middleware->web(append: [
            SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Log suspicious responses (403 forbidden, 419 CSRF, 429 throttled, 404 on protected paths)
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            $status = $e->getStatusCode();

            if (in_array($status, [403, 419, 429], true)
                || ($status === 404 && $request->is('items/*', 'admin', 'admin/*'))) {
                SecurityLog::warning('HTTP '.$status.' response', [
                    'method' => $request->method(),
                    'path' => $request->path(),
                ]);
            }

            return null; // let Laravel render the normal error page
        });
    })->create();
