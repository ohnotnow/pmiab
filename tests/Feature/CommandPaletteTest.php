<?php

use App\Enums\ProjectStatus;
use App\Livewire\CommandPalette;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Livewire\Livewire;

test('the command palette searches projects by name', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id, 'name' => 'PowerFlex Migration']);
    Project::factory()->create(['name' => 'Unrelated Thing']);

    Livewire::actingAs($user)
        ->test(CommandPalette::class)
        ->set('search', 'PowerFlex')
        ->assertSee('PowerFlex Migration')
        ->assertDontSee('Unrelated Thing');
});

test('project search is case-insensitive', function () {
    $user = User::factory()->create();
    Project::factory()->create(['owner_id' => $user->id, 'name' => 'Atlas Rebuild']);

    Livewire::actingAs($user)
        ->test(CommandPalette::class)
        ->set('search', 'atlas')
        ->assertSee('Atlas Rebuild');
});

test('task search is case-insensitive', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Configure DNS Records']);

    Livewire::actingAs($user)
        ->test(CommandPalette::class)
        ->set('search', 'dns records')
        ->assertSee('Configure DNS Records');
});

test('the command palette searches tasks by title', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Configure DNS records']);

    Livewire::actingAs($user)
        ->test(CommandPalette::class)
        ->set('search', 'DNS')
        ->assertSee('Configure DNS records');
});

test('the command palette shows matching nav links', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(CommandPalette::class)
        ->set('search', 'sett')
        ->assertSee('Settings');
});

test('the command palette shows project commands when given a project prop', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id, 'name' => 'AD Migration']);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class, ['project' => $project])
        ->assertSee('AD Migration')
        ->assertSee('Change status')
        ->assertSee('Edit project')
        ->assertSee('Add task');
});

test('the change status command updates the project status', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->active()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class, ['project' => $project])
        ->call('changeProjectStatus', 'on_hold');

    expect($project->fresh()->status)->toBe(ProjectStatus::OnHold);
});

test('the edit project command dispatches to the parent', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class, ['project' => $project])
        ->call('executeCommand', 'editProject')
        ->assertDispatched('openEditForm');
});

test('typing filters project commands alongside global search results', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id, 'name' => 'AD Migration']);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class, ['project' => $project])
        ->set('search', 'edit')
        ->assertSee('Edit project')
        ->assertDontSee('Add task')
        ->assertDontSee('Change status');
});

test('executing a command clears the search input', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class, ['project' => $project])
        ->set('search', 'edit')
        ->call('executeCommand', 'editProject')
        ->assertSet('search', '');
});
