<?php

namespace App\Shared\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

trait HasPagination
{
    /**
     * Formatear respuesta paginada
     */
    protected function paginatedResponse(LengthAwarePaginator $paginator, $resourceClass, string $message = 'Resources retrieved successfully'): array
    {
        return [
            'statusCode' => 200,
            'message' => $message,
            'data' => $resourceClass::collection($paginator->items()),
            'pagination' => [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'has_more_pages' => $paginator->hasMorePages(),
            ]
        ];
    }

    /**
     * Obtener el tamaño de página desde el request
     */
    protected function getPerPage(int $default = 15, int $max = 100): int|string
    {
        $perPage = request()->query('per_page', $default);

        if ($perPage === 'all') {
            return 'all';
        }

        $perPage = (int) $perPage;

        // Limitar el máximo de items por página
        return min($perPage, $max);
    }
}
