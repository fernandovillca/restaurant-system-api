<?php

namespace App\Modules\Test\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Test\DTOs\TaskDTO;
use App\Modules\Test\Requests\StoreTaskRequest;
use App\Modules\Test\Requests\UpdateTaskRequest;
use App\Modules\Test\Resources\TaskResource;
use App\Modules\Test\Services\TaskService;
use App\Shared\Traits\ApiResponse;
use App\Shared\Traits\HasPagination;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    use ApiResponse, HasPagination;

    public function __construct(
        private readonly TaskService $taskService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $perPage = $this->getPerPage();

        // Si per_page es 'all', traer todos sin paginar
        if ($perPage === 'all') {
            $tasks = $this->taskService->getAllTasks();

            return $this->successResponse(
                TaskResource::collection($tasks),
                'Tasks retrieved successfully'
            );
        }

        // Obtener tareas paginadas
        $tasks = $this->taskService->getAllTasks($perPage);

        return response()->json(
            $this->paginatedResponse($tasks, TaskResource::class, 'Tasks retrieved successfully')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $dto = TaskDTO::fromRequest($request);
        $task = $this->taskService->createTask($dto);

        return $this->createdResponse(
            new TaskResource($task),
            'Task created successfully'
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return $this->notFoundResponse(
                'Task not found',
                'The requested task does not exist'
            );
        }

        return $this->successResponse(
            new TaskResource($task),
            'Task retrieved successfully'
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return $this->notFoundResponse(
                'Task not found',
                'The requested task does not exist'
            );
        }

        $dto = TaskDTO::fromRequest($request);
        $updatedTask = $this->taskService->updateTask($task, $dto);

        return $this->updatedResponse(
            new TaskResource($updatedTask),
            'Task updated successfully'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return $this->notFoundResponse(
                'Task not found',
                'The requested task does not exist'
            );
        }

        $this->taskService->deleteTask($task);

        return $this->deletedResponse('Task deleted successfully');
    }
}
