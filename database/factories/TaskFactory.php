<?php

namespace Database\Factories;

use App\Modules\Test\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class TaskFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Task::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->optional(0.7)->paragraph(),
            'is_completed' => fake()->boolean(30), // 30% completadas
            'due_date' => fake()->optional(0.8)->dateTimeBetween('now', '+30 days'),
        ];
    }

    /**
     * Indica que la tarea está completada.
     */
    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_completed' => true,
        ]);
    }

    /**
     * Indica que la tarea está pendiente.
     */
    public function pending(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_completed' => false,
        ]);
    }

    /**
     * Indica que la tarea está vencida.
     */
    public function overdue(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_completed' => false,
            'due_date' => fake()->dateTimeBetween('-30 days', '-1 day'),
        ]);
    }
}
