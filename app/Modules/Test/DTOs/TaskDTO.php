<?php

namespace App\Modules\Test\DTOs;

use Illuminate\Http\Request;

class TaskDTO
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description,
        public readonly bool $isCompleted,
        public readonly ?string $dueDate,
    ) {}

    /**
     * Crear un DTO desde un Request validado
     */
    public static function fromRequest(Request $request): self
    {
        return new self(
            title: $request->input('title'),
            description: $request->input('description'),
            isCompleted: $request->boolean('is_completed', false),
            dueDate: $request->input('due_date'),
        );
    }

    /**
     * Crear un DTO desde un array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            isCompleted: $data['is_completed'] ?? false,
            dueDate: $data['due_date'] ?? null,
        );
    }

    /**
     * Convertir el DTO a un array para guardar en la BD
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'is_completed' => $this->isCompleted,
            'due_date' => $this->dueDate,
        ];
    }
}
