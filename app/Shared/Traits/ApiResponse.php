<?php

namespace App\Shared\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Respuesta exitosa
     */
    protected function successResponse($data = null, string $message = 'Success', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'statusCode' => $statusCode,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Respuesta de error
     */
    protected function errorResponse(string $message = 'Internal server error', int $statusCode = 500, $errors = null, string $error = null): JsonResponse
    {
        $response = [
            'statusCode' => $statusCode,
            'message' => $message,
        ];

        if ($error) {
            $response['error'] = $error;
        }

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Respuesta para recurso no encontrado
     */
    protected function notFoundResponse(string $message = 'Not Found', string $error = 'Resource not found'): JsonResponse
    {
        return $this->errorResponse($message, 404, null, $error);
    }

    /**
     * Respuesta para validación fallida (Bad Request)
     */
    protected function validationErrorResponse($errors, string $message = 'Validation failed'): JsonResponse
    {
        return $this->errorResponse($message, 400, $errors, 'Bad Request');
    }

    /**
     * Respuesta para recurso creado
     */
    protected function createdResponse($data = null, string $message = 'Resource created successfully'): JsonResponse
    {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Respuesta para recurso actualizado
     */
    protected function updatedResponse($data = null, string $message = 'Resource updated successfully'): JsonResponse
    {
        return $this->successResponse($data, $message, 200);
    }

    /**
     * Respuesta para recurso eliminado
     */
    protected function deletedResponse(string $message = 'Resource deleted successfully'): JsonResponse
    {
        return $this->successResponse(null, $message, 200);
    }

    /**
     * Respuesta para no autorizado
     */
    protected function unauthorizedResponse(string $message = 'Unauthorized'): JsonResponse
    {
        return $this->errorResponse($message, 401, null, 'Unauthorized');
    }

    /**
     * Respuesta para prohibido
     */
    protected function forbiddenResponse(string $message = 'Forbidden'): JsonResponse
    {
        return $this->errorResponse($message, 403, null, 'Forbidden');
    }

    /**
     * Respuesta para conflicto
     */
    protected function conflictResponse(string $message = 'Conflict', $errors = null): JsonResponse
    {
        return $this->errorResponse($message, 409, $errors, 'Conflict');
    }
}
