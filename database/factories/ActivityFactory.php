<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    public function definition(): array
    {
        $project = Project::factory()->create();

        return [
            'subject_type' => Project::class,
            'subject_id' => $project->id,
            'project_id' => $project->id,
            'causer_id' => User::factory(),
            'type' => 'note',
            'description' => fake()->sentence(),
        ];
    }
}
