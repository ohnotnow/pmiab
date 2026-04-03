<?php

use App\Enums\ActivityType;
use App\Enums\RiskStatus;
use App\Enums\TaskStatus;
use App\Livewire\ProjectShow;
use App\Models\Activity;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Risk;
use App\Models\Task;
use App\Models\User;

test('a project owner can view their project', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id, 'name' => 'PowerFlex Migration']);

    $this->actingAs($owner)
        ->get(route('projects.show', $project))
        ->assertOk()
        ->assertSee('PowerFlex Migration');
});

test('a non-member cannot view a project', function () {
    $outsider = User::factory()->create();
    $project = Project::factory()->create();

    $this->actingAs($outsider)
        ->get(route('projects.show', $project))
        ->assertForbidden();
});

test('a project owner can delete their project', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('delete')
        ->assertRedirect(route('projects.index'));

    expect(Project::find($project->id))->toBeNull();
});

test('a member cannot delete a project', function () {
    $member = User::factory()->create();
    $project = Project::factory()->create();
    $project->members()->attach($member);

    Livewire\Livewire::actingAs($member)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('delete')
        ->assertForbidden();

    expect(Project::find($project->id))->not->toBeNull();
});

test('the edit button is visible to the owner but not to a member', function () {
    $owner = User::factory()->create();
    $member = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $project->members()->attach($member);

    $this->actingAs($owner)
        ->get(route('projects.show', $project))
        ->assertSee('Edit');

    $this->actingAs($member)
        ->get(route('projects.show', $project))
        ->assertDontSee('Edit');
});

test('a project owner can add a milestone', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->set('milestoneForm.name', 'Design Complete')
        ->set('milestoneForm.target_date', '2026-06-01')
        ->call('addMilestone')
        ->assertHasNoErrors();

    expect($project->fresh()->milestones)->toHaveCount(1)
        ->and($project->fresh()->milestones->first()->name)->toBe('Design Complete');
});

test('a project owner can mark a milestone as complete', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('completeMilestone', $milestone->id);

    expect($milestone->fresh()->actual_date)->not->toBeNull();
});

test('a project owner can delete a milestone', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $milestone = Milestone::factory()->create(['project_id' => $project->id]);
    $otherMilestone = Milestone::factory()->create(['project_id' => $project->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('deleteMilestone', $milestone->id);

    expect(Milestone::find($milestone->id))->toBeNull()
        ->and(Milestone::find($otherMilestone->id))->not->toBeNull();
});

test('a member cannot add milestones', function () {
    $member = User::factory()->create();
    $project = Project::factory()->create();
    $project->members()->attach($member);

    Livewire\Livewire::actingAs($member)
        ->test(ProjectShow::class, ['project' => $project])
        ->set('milestoneForm.name', 'Sneaky Milestone')
        ->call('addMilestone')
        ->assertForbidden();

    expect($project->fresh()->milestones)->toHaveCount(0);
});

test('a project owner can add a risk', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->set('riskForm.title', 'Key person dependency')
        ->set('riskForm.type', 'risk')
        ->set('riskForm.owner_id', $owner->id)
        ->call('addRisk')
        ->assertHasNoErrors();

    expect($project->fresh()->risks)->toHaveCount(1)
        ->and($project->fresh()->risks->first()->title)->toBe('Key person dependency');
});

test('a project owner can delete a risk', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $risk = Risk::factory()->create(['project_id' => $project->id]);
    $otherRisk = Risk::factory()->create(['project_id' => $project->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('deleteRisk', $risk->id);

    expect(Risk::find($risk->id))->toBeNull()
        ->and(Risk::find($otherRisk->id))->not->toBeNull();
});

test('a project owner can change a risk status', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $risk = Risk::factory()->create(['project_id' => $project->id, 'status' => 'open']);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('updateRiskStatus', $risk->id, 'mitigating');

    expect($risk->fresh()->status)->toBe(RiskStatus::Mitigating);
});

test('a project owner can add a task', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->set('taskForm.title', 'Set up DNS records')
        ->set('taskForm.assignee_id', $owner->id)
        ->call('addTask')
        ->assertHasNoErrors();

    expect($project->fresh()->tasks)->toHaveCount(1)
        ->and($project->fresh()->tasks->first()->title)->toBe('Set up DNS records');
});

test('a project owner can delete a task', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $task = Task::factory()->create(['project_id' => $project->id]);
    $otherTask = Task::factory()->create(['project_id' => $project->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('deleteTask', $task->id);

    expect(Task::find($task->id))->toBeNull()
        ->and(Task::find($otherTask->id))->not->toBeNull();
});

test('a project owner can change a task status', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'backlog']);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('updateTaskStatus', $task->id, 'in_progress');

    expect($task->fresh()->status)->toBe(TaskStatus::InProgress);
});

test('a project owner can add a note to the activity feed', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->set('activityNote', 'Stakeholder meeting went well')
        ->set('activityType', 'note')
        ->call('addActivityNote')
        ->assertHasNoErrors();

    $activity = Activity::where('project_id', $project->id)->first();
    expect($activity)->not->toBeNull()
        ->and($activity->type)->toBe(ActivityType::Note)
        ->and($activity->description)->toBe('Stakeholder meeting went well');
});

test('the overview tab shows cross-project dependencies', function () {
    $owner = User::factory()->create();
    $blocked = Project::factory()->active()->create(['owner_id' => $owner->id, 'name' => 'Portal Redesign']);
    $blocker = Project::factory()->active()->create(['owner_id' => $owner->id, 'name' => 'AD Migration']);
    $blocked->blockedBy()->attach($blocker);

    $this->actingAs($owner)
        ->get(route('projects.show', $blocked))
        ->assertOk()
        ->assertSee('AD Migration')
        ->assertSee('Blocked by');
});
