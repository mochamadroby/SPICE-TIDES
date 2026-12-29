<?php

use App\Http\Middleware\EnsureAdmin;
use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['admin' => EnsureAdmin::class]);
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('api/*') ? null : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            if ($e instanceof ValidationException) {
                return ApiResponse::fail('Validasi gagal.', 422, $e->errors());
            }

            if ($e instanceof AuthenticationException) {
                return ApiResponse::fail('Belum login atau token tidak valid.', 401);
            }

            if ($e instanceof QueryException && $e->getCode() === '23000') {
                return ApiResponse::fail('Data masih dipakai atau duplikat.', 409);
            }

            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $message = match ($status) {
                    403 => 'Akses ditolak.',
                    404 => 'Data atau endpoint tidak ditemukan.',
                    405 => 'Metode HTTP tidak diizinkan.',
                    429 => 'Terlalu banyak permintaan.',
                    default => 'Permintaan gagal.',
                };

                return ApiResponse::fail($message, $status, [], $e->getHeaders());
            }

            return ApiResponse::fail(config('app.debug') ? $e->getMessage() : 'Kesalahan server.', 500);
        });
    })->create();
