<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\CheckBlacklist::class,
        ]);
        
        $middleware->alias([
            'admin'        => \App\Http\Middleware\AdminMiddleware::class,
            'two_factor'   => \App\Http\Middleware\TwoFactorMiddleware::class,
            'feature'      => \App\Http\Middleware\CheckFeatureLimit::class,
            'guest.limit'  => \App\Http\Middleware\GuestFeatureLimit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle 419 Page Expired — redirect back with input preserved and a clear message
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Session expired. Please refresh and try again.'], 419);
            }
            return redirect()->back()
                ->withInput($request->except(['_token', 'password', 'password_confirmation']))
                ->with('error', 'Your session expired. Please try again — your form data has been preserved.');
        });
    })->create();
