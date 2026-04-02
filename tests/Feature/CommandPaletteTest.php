<?php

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

test('the command palette searches tasks by title', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $user->id]);
    Task::factory()->create(['project_id' => $project->id, 'title' => 'Configure DNS records']);

    Livewire::actingAs($user)
        ->test(CommandPalette::class)
        ->set('search', 'DNS')
        ->assertSee('Configure DNS records');
});
