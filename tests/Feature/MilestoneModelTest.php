<?php

use App\Models\Milestone;
use App\Models\Project;

test('a milestone can be created via factory', function () {
    $milestone = Milestone::factory()->create();

    expect($milestone)->toBeInstanceOf(Milestone::class)
        ->and($milestone->name)->not->toBeNull()
        ->and($milestone->project)->toBeInstanceOf(Project::class);
});

test('isOverdue returns true when target date is past and no actual date', function () {
    $overdue = Milestone::factory()->create(['target_date' => now()->subDay(), 'actual_date' => null]);
    $completed = Milestone::factory()->create(['target_date' => now()->subDay(), 'actual_date' => now()]);
    $future = Milestone::factory()->create(['target_date' => now()->addMonth()]);
    $noDate = Milestone::factory()->create(['target_date' => null]);

    expect($overdue->isOverdue())->toBeTrue()
        ->and($completed->isOverdue())->toBeFalse()
        ->and($future->isOverdue())->toBeFalse()
        ->and($noDate->isOverdue())->toBeFalse();
});

test('deleting a project cascades to its milestones', function () {
    $project = Project::factory()->create();
    Milestone::factory()->count(3)->create(['project_id' => $project->id]);

    $project->delete();

    expect(Milestone::where('project_id', $project->id)->count())->toBe(0);
});

test('project milestones are ordered by sort_order', function () {
    $project = Project::factory()->create();
    $third = Milestone::factory()->create(['project_id' => $project->id, 'sort_order' => 3, 'name' => 'Third']);
    $first = Milestone::factory()->create(['project_id' => $project->id, 'sort_order' => 1, 'name' => 'First']);
    $second = Milestone::factory()->create(['project_id' => $project->id, 'sort_order' => 2, 'name' => 'Second']);

    $names = $project->milestones->pluck('name')->toArray();
    expect($names)->toBe(['First', 'Second', 'Third']);
});
