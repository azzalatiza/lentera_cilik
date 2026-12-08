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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->validateCsrfTokens(except: [
            'logout',
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Sesi CSRF telah kedaluwarsa. Silakan muat ulang halaman.'], 419);
                }

                if ($request->is('register-balita') || $request->is('register')) {
                    return back()->withInput()->with('error', 'Sesi halaman Anda telah diperbarui demi keamanan. Silakan periksa data dan tekan tombol simpan sekali lagi.');
                }

                if (auth()->check()) {
                    return back()->withInput()->with('error', 'Sesi halaman Anda telah diperbarui demi keamanan. Silakan kirim ulang formulir.');
                }

                return redirect()->route('login')->withErrors([
                    'email' => 'Sesi Anda telah berakhir karena tidak aktif. Silakan masuk kembali.',
                ]);
            }
        });

        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi CSRF telah kedaluwarsa. Silakan muat ulang halaman.'], 419);
            }

            if ($request->is('register-balita') || $request->is('register')) {
                return back()->withInput()->with('error', 'Sesi halaman Anda telah diperbarui demi keamanan. Silakan periksa data dan tekan tombol simpan sekali lagi.');
            }

            if (auth()->check()) {
                return back()->withInput()->with('error', 'Sesi halaman Anda telah diperbarui demi keamanan. Silakan kirim ulang formulir.');
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Sesi Anda telah berakhir karena tidak aktif. Silakan masuk kembali.',
            ]);
        });
    })->create();
