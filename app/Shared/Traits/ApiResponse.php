<?php

namespace App\Shared\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

trait ApiResponse
{
    protected function successResponse(
        $data = null,
        string $message = 'Operación exitosa',
        int $statusCode = 200
    ): JsonResponse {
        $response = [
            'statusCode' => $statusCode,
            'message' => $message,
        ];

        if ($data !== null) {
            if ($data instanceof ResourceCollection && $data->resource instanceof LengthAwarePaginator) {
                $paginator = $data->resource;

                $response['data'] = $data->items();
                $response['meta'] = [
                    'total' => $paginator->total(),
                    'page' => $paginator->currentPage(),
                    'limit' => $paginator->perPage(),
                ];
            } else {
                $response['data'] = $data;
            }
        }

        return response()->json($response, $statusCode);
    }

    protected function errorResponse(
        string $message = 'Error en la operación',
        int $statusCode = 400,
        $errors = null
    ): JsonResponse {
        $response = [
            'statusCode' => $statusCode,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    protected function validationErrorResponse($errors): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $errors,
        ], 422);
    }

    protected function unauthorizedResponse(string $message = 'No autorizado'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 401);
    }

    protected function forbiddenResponse(string $message = 'No tienes permisos para esta acción'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 403);
    }

    protected function notFoundResponse(string $message = 'Recurso no encontrado'): JsonResponse
    {
        return response()->json([
            'statusCode' => 404,
            'message' => $message,
            'error' => "Not Found"
        ], 404);
    }

    protected function createdResponse($data, string $message = 'Recurso creado exitosamente'): JsonResponse
    {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Respuesta de recurso eliminado
     */
    protected function deletedResponse(string $message = 'Recurso eliminado exitosamente'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
        ], 200);
    }
}
