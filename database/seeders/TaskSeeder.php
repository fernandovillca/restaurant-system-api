<?php

namespace Database\Seeders;

use App\Modules\Test\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear 5 tareas pendientes
        Task::factory()
            ->count(50)
            ->pending()
            ->create();

        // Crear 3 tareas completadas
        Task::factory()
            ->count(30)
            ->completed()
            ->create();

        // Crear 2 tareas vencidas
        Task::factory()
            ->count(20)
            ->overdue()
            ->create();

        // Crear algunas tareas específicas para pruebas
        Task::factory()->create([
            'title' => 'Configurar proyecto Laravel',
            'description' => 'Crear la estructura modular del proyecto',
            'is_completed' => true,
            'due_date' => now()->subDays(2),
        ]);

        Task::factory()->create([
            'title' => 'Implementar autenticación',
            'description' => 'Configurar Sanctum para la API REST',
            'is_completed' => false,
            'due_date' => now()->addDays(5),
        ]);

        Task::factory()->create([
            'title' => 'Crear módulo de productos',
            'description' => 'Desarrollar el CRUD completo de productos del restaurante',
            'is_completed' => false,
            'due_date' => now()->addDays(10),
        ]);
    }
}
