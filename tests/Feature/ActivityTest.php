<?php

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

test('changing a project status auto-records an activity', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create(['status' => 'draft']);

    expect(Activity::where('project_id', $project->id)->count())->toBe(0);

    $project->update(['status' => 'active']);

    $activity = Activity::where('project_id', $project->id)->first();

    expect($activity)->not->toBeNull()
        ->and($activity->type)->toBe(ActivityType::StatusChange)
        ->and($activity->causer_id)->toBe($user->id)
        ->and($activity->project_id)->toBe($project->id)
        ->and($activity->metadata['old_status'])->toBe('draft')
        ->and($activity->metadata['new_status'])->toBe('active');
});

test('changing a task status auto-records an activity with correct project_id', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create();
    $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog']);
    $task->update(['status' => 'in_progress']);

    $activity = Activity::where('project_id', $project->id)->first();

    expect($activity)->not->toBeNull()
        ->and($activity->type)->toBe(ActivityType::StatusChange)
        ->and($activity->project_id)->toBe($project->id)
        ->and($activity->subject_type)->toBe(Task::class)
        ->and($activity->subject_id)->toBe($task->id);
});

test('a manual note can be recorded on a project', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create();
    $project->recordActivity(ActivityType::Note, 'Stakeholder meeting went well');

    $activity = Activity::where('project_id', $project->id)->first();

    expect($activity)->not->toBeNull()
        ->and($activity->type)->toBe(ActivityType::Note)
        ->and($activity->description)->toBe('Stakeholder meeting went well')
        ->and($activity->causer_id)->toBe($user->id);
});
