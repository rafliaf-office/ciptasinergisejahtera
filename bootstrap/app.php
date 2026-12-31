<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

require_once dirname(__DIR__) . '/app/Services/IdEncryptionHelper.php';
require_once dirname(__DIR__) . '/app/helpers.php';

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: [
            \App\Http\Middleware\PreventBackHistory::AUTH_MARKER_COOKIE,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\DecryptRouteParameters::class,
            \App\Http\Middleware\PreventBackHistory::class,
            \App\Http\Middleware\RecordActivityNotification::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);

        // Ensure PreventBackHistory runs after StartSession and before Authenticate
        // so 302 /login redirects and 403/419 responses also receive no-store headers
        // and clear the depo_auth_active marker cookie.
        $middleware->prependToPriorityList(
            before: \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            prepend: \App\Http\Middleware\PreventBackHistory::class,
        );

        // Laravel 13 Auth Redirects: guest wajib ke /login, user terautentikasi ke dashboard masing-masing
        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));
        $middleware->redirectUsersTo(fn (Request $request) => \App\Http\Controllers\AuthController::resolveDashboardPath($request->user()));

        // Daftarkan middleware bawaan Spatie di sini
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
