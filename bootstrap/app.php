<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        // Meredirect user yang sudah login ketika mengakses halaman guest.
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            if ($user) {
                if ($user->role === 'admin') {
                    return route('admin.dashboard');
                } elseif ($user->role === 'owner') {
                    return route('owner.dashboard');
                } elseif ($user->role === 'pelanggan') {
                    return route('pelanggan.dashboard');
                }
            }

            return '/';
        });

        // Pengecualian CSRF untuk notifikasi pembayaran Midtrans.
        $middleware->validateCsrfTokens(except: [
            'midtrans/notification',
        ]);

        // Cegah Safari iOS / browser HP menyimpan form CSRF lama di cache (BFCache).
        $middleware->appendToGroup('web', function (Request $request, \Closure $next) {
            $response = $next($request);
            if ($request->isMethod('GET') && str_contains((string) $response->headers->get('Content-Type', ''), 'text/html')) {
                $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
                $response->headers->set('Pragma', 'no-cache');
            }
            return $response;
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, \Throwable $e, Request $request) {
            if ($response->getStatusCode() === 419 && ! $request->expectsJson()) {
                $target = $request->is('login', 'register')
                    ? route('login')
                    : (url()->previous() && url()->previous() !== $request->fullUrl() ? url()->previous() : route('login'));

                return redirect($target)->withErrors([
                    'email' => 'Sesi halaman sempat kedaluwarsa, silakan coba kirim ulang.',
                ]);
            }

            return $response;
        });
    })->create();

if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
    $app->useStoragePath('/tmp/storage');
}

return $app;