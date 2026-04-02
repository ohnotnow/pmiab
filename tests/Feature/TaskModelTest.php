<?php

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

test('a task can be created via factory', function () {
    $task = Task::factory()->create();

    expect($task)->toBeInstanceOf(Task::class)
        ->and($task->title)->not->toBeNull()
        ->and($task->project)->toBeInstanceOf(Project::class)
        ->and($task->assignee)->toBeInstanceOf(User::class)
        ->and($task->status)->toBe(TaskStatus::Backlog);
});

test('a task can have blocked-by dependencies', function () {
    $project = Project::factory()->create();
    $blocker = Task::factory()->create(['project_id' => $project->id, 'status' => 'in_progress']);
    $blocked = Task::factory()->create(['project_id' => $project->id]);

    $blocked->blockedBy()->attach($blocker);

    expect($blocked->blockedBy)->toHaveCount(1)
        ->and($blocked->isBlocked())->toBeTrue()
        ->and($blocker->blocking)->toHaveCount(1);
});

test('isBlocked returns false when all blockers are done', function () {
    $project = Project::factory()->create();
    $blocker = Task::factory()->done()->create(['project_id' => $project->id]);
    $task = Task::factory()->create(['project_id' => $project->id]);
    $task->blockedBy()->attach($blocker);

    expect($task->isBlocked())->toBeFalse();
});

test('isOverdue returns true for past due tasks not done', function () {
    $overdue = Task::factory()->overdue()->create();
    $done = Task::factory()->done()->create(['due_date' => now()->subDay()]);
    $future = Task::factory()->create(['due_date' => now()->addMonth()]);

    expect($overdue->isOverdue())->toBeTrue()
        ->and($done->isOverdue())->toBeFalse()
        ->and($future->isOverdue())->toBeFalse();
});

test('deleting a project cascades to its tasks', function () {
    $project = Project::factory()->create();
    Task::factory()->count(3)->create(['project_id' => $project->id]);

    $project->delete();

    expect(Task::where('project_id', $project->id)->count())->toBe(0);
});
