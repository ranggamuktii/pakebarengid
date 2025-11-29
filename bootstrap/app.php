<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Exceptions\InvalidSignatureException;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust all proxies (useful for serverless/platform deployments)
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (InvalidSignatureException $e, $request) {
            session()->flash('verification_status', 'failed');
            return to_route('verification.status');
        });
    })->create();

if (env('APP_IS_SERVERLESS')) {
    $bootstrapCachePath = '/tmp/bootstrap/cache';
    if (!is_dir($bootstrapCachePath)) {
        mkdir($bootstrapCachePath, 0755, true);
    }
    $app->useBootstrapPath('/tmp/bootstrap');

    $storagePath = '/tmp/storage';
    if (!is_dir($storagePath)) {
        mkdir($storagePath, 0755, true);
    }

    $storageSubDirs = ['app', 'framework/cache', 'framework/sessions', 'framework/views', 'logs'];
    foreach ($storageSubDirs as $dir) {
        $path = $storagePath . '/' . $dir;
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }

    $app->useStoragePath($storagePath);
}

return $app;
