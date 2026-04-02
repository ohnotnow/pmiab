<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => 'backlog',
            'assignee_id' => User::factory(),
            'due_date' => now()->addWeeks(fake()->numberBetween(1, 8)),
            'sort_order' => 0,
        ];
    }

    public function todo(): static
    {
        return $this->state(fn () => ['status' => 'todo']);
    }

    public function inProgress(): static
    {
        return $this->state(fn () => ['status' => 'in_progress']);
    }

    public function done(): static
    {
        return $this->state(fn () => ['status' => 'done']);
    }

    public function blocked(): static
    {
        return $this->state(fn () => ['status' => 'blocked']);
    }

    public function overdue(): static
    {
        return $this->state(fn () => [
            'status' => 'in_progress',
            'due_date' => now()->subWeek(),
        ]);
    }
}
