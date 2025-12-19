<?php

namespace App\Modules\Category\Controllers;

use App\Modules\Category\Requests\StoreCategoryRequest;
use App\Modules\Category\Requests\UpdateCategoryRequest;
use App\Modules\Category\Resources\CategoryResource;
use App\Modules\Category\Services\CategoryService;
use App\Shared\Controllers\Controller;
use App\Shared\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    use ApiResponse;

    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(): JsonResponse
    {
        $categories = $this->shouldPaginate()
            ? $this->categoryService->getPaginated($this->getPaginationLimit())
            : $this->categoryService->getAll();

        return $this->successResponse(
            CategoryResource::collection($categories),
            'Listado de categorías obtenido'
        );
    }

    public function show(int $id): JsonResponse
    {
        try {
            $this->validateNumericId($id);

            $category = $this->categoryService->getById($id);

            return $this->successResponse(
                new CategoryResource($category),
                'Categoría obtenida exitosamente'
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->notFoundResponse('Categoría no encontrada');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener la categoría: ' . $e->getMessage(), 500);
        }
    }

    private function validateNumericId($id): ?JsonResponse
    {
        if (!is_numeric($id)) {
            return $this->errorResponse('El ID debe ser un número válido', 400);
        }
        return null;
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Categoría creada exitosamente',
            'data' => new CategoryResource($category)
        ], 201);
    }



    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        $category = $this->categoryService->update($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Categoría actualizada exitosamente',
            'data' => new CategoryResource($category)
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->categoryService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Categoría eliminada exitosamente'
        ]);
    }

    private function shouldPaginate(): bool
    {
        $paginate = request()->input('paginate', false);
        return $paginate === 'true' || $paginate === true;
    }

    private function getPaginationLimit(): int
    {
        return request()->integer('limit', 10);
    }
}
