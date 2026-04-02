<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Risk;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Risk>
 */
class RiskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'owner_id' => User::factory(),
            'status' => 'open',
            'type' => 'risk',
        ];
    }

    public function issue(): static
    {
        return $this->state(fn () => ['type' => 'issue']);
    }

    public function mitigating(): static
    {
        return $this->state(fn () => ['status' => 'mitigating']);
    }

    public function closed(): static
    {
        return $this->state(fn () => ['status' => 'closed']);
    }
}
