<?php

use App\Livewire\ProjectIndex;
use App\Livewire\ProjectShow;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

test('a user can create a project via the flyout on project index', function () {
    $user = User::factory()->create();
    $member = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProjectIndex::class)
        ->set('createForm.name', 'PowerFlex Migration')
        ->set('createForm.code', 'PFX-001')
        ->set('createForm.description', 'Migrating to PowerFlex')
        ->set('createForm.start_date', '2026-04-01')
        ->set('createForm.target_end_date', '2026-07-01')
        ->set('createForm.member_ids', [$member->id])
        ->call('createProject')
        ->assertHasNoErrors();

    $project = Project::where('code', 'PFX-001')->first();
    expect($project)->not->toBeNull()
        ->and($project->name)->toBe('PowerFlex Migration')
        ->and($project->owner_id)->toBe($user->id)
        ->and($project->members)->toHaveCount(1);
});

test('a project owner can edit their project via the flyout on project show', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('openEditForm')
        ->set('editForm.name', 'Updated Name')
        ->call('updateProject')
        ->assertHasNoErrors();

    expect($project->fresh()->name)->toBe('Updated Name');
});

test('creating a project with missing required fields fails validation', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProjectIndex::class)
        ->set('createForm.name', '')
        ->set('createForm.code', '')
        ->call('createProject')
        ->assertHasErrors(['createForm.name', 'createForm.code']);

    expect(Project::count())->toBe(0);
});
