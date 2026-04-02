<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'code' => strtoupper(fake()->unique()->lexify('???-###')),
            'rag_status' => 'green',
            'status' => 'draft',
            'owner_id' => User::factory(),
            'start_date' => now(),
            'target_end_date' => now()->addMonths(3),
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => ['status' => 'active']);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => 'completed',
            'actual_end_date' => now(),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn () => [
            'status' => 'active',
            'target_end_date' => now()->subWeek(),
        ]);
    }
}
