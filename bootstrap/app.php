<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        // Register middleware dengan method yang benar
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'permission' => \App\Http\Middleware\PermissionMiddleware::class,
            'invitation.owner' => \App\Http\Middleware\CheckInvitationOwner::class,
            'guest.token' => \App\Http\Middleware\CheckGuestToken::class,
            'user.active' => \App\Http\Middleware\CheckUserActive::class,
            'admin' => \App\Http\Middleware\RedirectIfNotAdmin::class,

        ]);

        // Register middleware group (optional)
        // $middleware->group('admin', [
        //     \App\Http\Middleware\RoleMiddleware::class,
        // ]);

        // Register global middleware (optional)
        // $middleware->use([
        //     \App\Http\Middleware\TrustProxies::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*')
                || $request->routeIs('workspace.map-details', 'workspace.places')
                || ($request->routeIs('front.rsvp.store', 'front.wishes.*') && $request->expectsJson()),
        );
    })->create();
