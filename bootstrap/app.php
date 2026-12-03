<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Models\AppException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->report(function (Throwable $exception): void {
            if (
                $exception instanceof ValidationException ||
                $exception instanceof ModelNotFoundException ||
                ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() < 500)
            ) {
                return;
            }

            try {
                AppException::create([
                    'user_id' => auth()->id(),
                    'url' => app()->runningInConsole() ? null : request()->fullUrl(),
                    'exception_class' => $exception::class,
                    'message' => $exception->getMessage(),
                    'trace' => $exception->getTraceAsString(),
                ]);
            } catch (Throwable) {
            }
        });
    })->create();
