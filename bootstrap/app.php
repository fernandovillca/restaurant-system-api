<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {

                // Error 404 - Ruta no encontrada o parámetro inválido
                if ($e instanceof NotFoundHttpException) {
                    return response()->json([
                        'statusCode' => 404,
                        'message' => 'Ruta no encontrada',
                        'error' => "Not Found"
                    ], 404);
                }

                // Error de validación
                if ($e instanceof ValidationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error de validación',
                        'errors' => $e->errors(),
                    ], 422);
                }

                // Error de autenticación
                if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No autenticado. Token inválido o faltante.',
                    ], 401);
                }

                // Error de modelo no encontrado
                if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Registro no encontrado',
                    ], 404);
                }

                // Error de método no permitido
                if ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Método HTTP no permitido para esta ruta',
                    ], 405);
                }

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage() ?: 'Error interno del servidor',
                ], 500);
            }
        });
    })->create();
