<?php

namespace App\Modules\Test\Services;

use App\Modules\Test\DTOs\TaskDTO;
use App\Modules\Test\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskService
{
    /**
     * Obtener todas las tareas con paginación opcional
     */
    public function getAllTasks(?int $perPage = null)
    {
        $query = Task::orderBy('created_at', 'desc');

        if ($perPage) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    /**
     * Obtener una tarea por ID
     */
    public function getTaskById(int $id): ?Task
    {
        return Task::find($id);
    }

    /**
     * Crear una nueva tarea
     */
    public function createTask(TaskDTO $dto): Task
    {
        return Task::create($dto->toArray());
    }

    /**
     * Actualizar una tarea existente
     */
    public function updateTask(Task $task, TaskDTO $dto): Task
    {
        $task->update($dto->toArray());
        return $task->fresh();
    }

    /**
     * Eliminar una tarea
     */
    public function deleteTask(Task $task): bool
    {
        return $task->delete();
    }

    /**
     * Obtener solo tareas completadas
     */
    public function getCompletedTasks(): Collection
    {
        return Task::completed()->orderBy('updated_at', 'desc')->get();
    }

    /**
     * Obtener solo tareas pendientes
     */
    public function getPendingTasks(): Collection
    {
        return Task::pending()->orderBy('due_date', 'asc')->get();
    }

    /**
     * Obtener tareas vencidas
     */
    public function getOverdueTasks(): Collection
    {
        return Task::overdue()->orderBy('due_date', 'asc')->get();
    }
}
