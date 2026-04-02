<?php

use App\Livewire\ProjectForm;
use App\Models\Project;
use App\Models\User;
use Livewire\Livewire;

test('the create project page renders for an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('projects.create'))
        ->assertOk();
});

test('a user can create a project with valid data', function () {
    $user = User::factory()->create();
    $member = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProjectForm::class)
        ->set('name', 'PowerFlex Migration')
        ->set('code', 'PFX-001')
        ->set('description', 'Migrating to PowerFlex')
        ->set('start_date', '2026-04-01')
        ->set('target_end_date', '2026-07-01')
        ->set('member_ids', [$member->id])
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect();

    $project = Project::where('code', 'PFX-001')->first();
    expect($project)->not->toBeNull()
        ->and($project->name)->toBe('PowerFlex Migration')
        ->and($project->owner_id)->toBe($user->id)
        ->and($project->members)->toHaveCount(1);
});

test('validation fails with missing required fields', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProjectForm::class)
        ->set('name', '')
        ->set('code', '')
        ->call('save')
        ->assertHasErrors(['name', 'code']);

    expect(Project::count())->toBe(0);
});

test('a project owner can edit their project', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(ProjectForm::class, ['project' => $project])
        ->set('name', 'Updated Name')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect();

    expect($project->fresh()->name)->toBe('Updated Name');
});

test('a non-owner non-admin cannot access the edit form', function () {
    $outsider = User::factory()->create();
    $project = Project::factory()->create();

    Livewire::actingAs($outsider)
        ->test(ProjectForm::class, ['project' => $project])
        ->assertForbidden();
});

test('the code must be unique', function () {
    $user = User::factory()->create();
    Project::factory()->create(['code' => 'DUP-001']);

    Livewire::actingAs($user)
        ->test(ProjectForm::class)
        ->set('name', 'Test')
        ->set('code', 'DUP-001')
        ->call('save')
        ->assertHasErrors(['code']);
});

test('target end date must be after or equal to start date', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ProjectForm::class)
        ->set('name', 'Test')
        ->set('code', 'TST-001')
        ->set('start_date', '2026-07-01')
        ->set('target_end_date', '2026-01-01')
        ->call('save')
        ->assertHasErrors(['target_end_date']);
});
