<?php

use App\Enums\ProjectStatus;
use App\Livewire\CommandPalette;
use App\Livewire\ProjectShow;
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

test('the command palette shows project commands when on a project page', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id, 'name' => 'AD Migration']);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class)
        ->dispatch('setCommandPaletteContext', projectId: $project->id)
        ->assertSee('AD Migration')
        ->assertSee('Change status')
        ->assertSee('Edit project')
        ->assertSee('Add task');
});

test('project show dispatches command palette context on mount', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->assertDispatched('setCommandPaletteContext', projectId: $project->id);
});

test('the change status command updates the project status', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->active()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class)
        ->dispatch('setCommandPaletteContext', projectId: $project->id)
        ->call('changeProjectStatus', 'on_hold');

    expect($project->fresh()->status)->toBe(ProjectStatus::OnHold);
});

test('the edit project command dispatches to project show', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class)
        ->dispatch('setCommandPaletteContext', projectId: $project->id)
        ->call('executeCommand', 'editProject')
        ->assertDispatched('openEditForm');
});

test('typing filters project commands alongside global search results', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id, 'name' => 'AD Migration']);

    Livewire::actingAs($owner)
        ->test(CommandPalette::class)
        ->dispatch('setCommandPaletteContext', projectId: $project->id)
        ->set('search', 'edit')
        ->assertSee('Edit project')
        ->assertDontSee('Add task')
        ->assertDontSee('Change status');
});
