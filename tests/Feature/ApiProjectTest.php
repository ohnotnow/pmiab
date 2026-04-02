<?php

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('the projects API requires authentication', function () {
    $this->getJson('/api/v1/projects')
        ->assertUnauthorized();
});

test('an authenticated user can list their projects via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id, 'name' => 'My API Project']);
    Project::factory()->create(['name' => 'Not Mine']);

    Sanctum::actingAs($user);

    $this->getJson('/api/v1/projects')
        ->assertOk()
        ->assertJsonFragment(['name' => 'My API Project'])
        ->assertJsonMissing(['name' => 'Not Mine']);
});

test('the summary overview endpoint returns RAG counts', function () {
    $user = User::factory()->create();
    Project::factory()->create(['owner_id' => $user->id, 'rag_status' => 'green']);
    Project::factory()->create(['owner_id' => $user->id, 'rag_status' => 'amber']);
    Project::factory()->create(['owner_id' => $user->id, 'rag_status' => 'red']);

    Sanctum::actingAs($user);

    $this->getJson('/api/v1/summary/overview')
        ->assertOk()
        ->assertJsonFragment(['total_projects' => 3])
        ->assertJsonPath('rag_counts.green', 1)
        ->assertJsonPath('rag_counts.amber', 1)
        ->assertJsonPath('rag_counts.red', 1);
});

test('a task status can be updated via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog']);

    Sanctum::actingAs($user);

    $this->patchJson("/api/v1/tasks/{$task->id}/status", ['status' => 'in_progress'])
        ->assertOk()
        ->assertJsonFragment(['status' => 'in_progress']);

    expect($task->fresh()->status)->toBe(TaskStatus::InProgress);
});
