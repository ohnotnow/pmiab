<?php

use App\Enums\ActivityType;
use App\Enums\RagStatus;
use App\Enums\TaskStatus;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Risk;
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
        ->assertJsonCount(1, 'data')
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

test('an authenticated user can view their project via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id, 'name' => 'Visible Project', 'code' => 'VIS-001']);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/projects/{$project->id}")
        ->assertOk()
        ->assertJsonFragment(['name' => 'Visible Project'])
        ->assertJsonFragment(['code' => 'VIS-001']);
});

test('a non-member cannot view a project via API', function () {
    $owner = User::factory()->create();
    $outsider = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Sanctum::actingAs($outsider);

    $this->getJson("/api/v1/projects/{$project->id}")
        ->assertForbidden();
});

test('a project owner can update RAG status via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id, 'rag_status' => 'green']);

    Sanctum::actingAs($user);

    $this->patchJson("/api/v1/projects/{$project->id}/rag-status", ['rag_status' => 'amber'])
        ->assertOk()
        ->assertJsonFragment(['rag_status' => 'amber']);

    expect($project->fresh()->rag_status)->toBe(RagStatus::Amber);
});

test('a non-owner member cannot update RAG status via API', function () {
    $owner = User::factory()->create();
    $member = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $project->members()->attach($member);

    Sanctum::actingAs($member);

    $this->patchJson("/api/v1/projects/{$project->id}/rag-status", ['rag_status' => 'red'])
        ->assertForbidden();
});

test('updating RAG status with an invalid value returns validation error', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);

    Sanctum::actingAs($user);

    $this->patchJson("/api/v1/projects/{$project->id}/rag-status", ['rag_status' => 'purple'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('rag_status');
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

test('an authenticated user can list tasks for their project via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'First Task']);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Second Task']);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/projects/{$project->id}/tasks")
        ->assertOk()
        ->assertJsonFragment(['title' => 'First Task'])
        ->assertJsonFragment(['title' => 'Second Task']);
});

test('tasks can be filtered by status via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Active Task', 'status' => 'in_progress']);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Backlog Task', 'status' => 'backlog']);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/projects/{$project->id}/tasks?status=in_progress")
        ->assertOk()
        ->assertJsonFragment(['title' => 'Active Task'])
        ->assertJsonMissing(['title' => 'Backlog Task']);
});

test('tasks can be filtered by assignee via API', function () {
    $user = User::factory()->create();
    $assignee = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Assigned Task', 'assignee_id' => $assignee->id]);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Unassigned Task', 'assignee_id' => $user->id]);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/projects/{$project->id}/tasks?assignee_id={$assignee->id}")
        ->assertOk()
        ->assertJsonFragment(['title' => 'Assigned Task'])
        ->assertJsonMissing(['title' => 'Unassigned Task']);
});

test('an authenticated user can list risks for their project via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    Risk::factory()->create(['project_id' => $project->id, 'title' => 'Supply chain delay']);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/projects/{$project->id}/risks")
        ->assertOk()
        ->assertJsonFragment(['title' => 'Supply chain delay']);
});

test('a non-member cannot list risks for a project via API', function () {
    $owner = User::factory()->create();
    $outsider = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Sanctum::actingAs($outsider);

    $this->getJson("/api/v1/projects/{$project->id}/risks")
        ->assertForbidden();
});

test('an authenticated user can list activity for their project via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    $project->recordActivity(ActivityType::Note, 'Test activity note');

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/projects/{$project->id}/activity")
        ->assertOk()
        ->assertJsonFragment(['description' => 'Test activity note']);
});

test('a project owner can add a note via API', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);

    Sanctum::actingAs($user);

    $this->postJson("/api/v1/projects/{$project->id}/activity", [
        'type' => 'note',
        'description' => 'Added via API',
    ])
        ->assertCreated()
        ->assertJsonFragment(['description' => 'Added via API']);

    expect(Activity::where('description', 'Added via API')->exists())->toBeTrue();
});

test('adding activity via API requires type and description', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);

    Sanctum::actingAs($user);

    $this->postJson("/api/v1/projects/{$project->id}/activity", [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['type', 'description']);
});

test('the at-risk endpoint returns red projects and overdue tasks', function () {
    $user = User::factory()->create();
    $redProject = Project::factory()->active()->create(['owner_id' => $user->id, 'rag_status' => 'red', 'name' => 'Red Project']);
    Task::factory()->create(['project_id' => $redProject->id, 'status' => 'todo', 'due_date' => now()->subDay(), 'title' => 'Overdue Task']);

    Sanctum::actingAs($user);

    $this->getJson('/api/v1/summary/at-risk')
        ->assertOk()
        ->assertJsonFragment(['name' => 'Red Project'])
        ->assertJsonFragment(['title' => 'Overdue Task']);
});

test('the weekly changes endpoint returns recent activity', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    $project->recordActivity(ActivityType::Note, 'Something happened this week');

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/summary/weekly-changes')
        ->assertOk()
        ->assertJsonFragment(['description' => 'Something happened this week']);

    expect($response->json('total_changes'))->toBeGreaterThanOrEqual(1);
});
