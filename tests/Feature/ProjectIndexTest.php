<?php

use App\Models\Project;
use App\Models\User;

test('the projects index page renders for an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('projects.index'))
        ->assertOk();
});

test('unauthenticated users are redirected to login', function () {
    $this->get(route('projects.index'))
        ->assertRedirect(route('login'));
});

test('a user sees only projects they own or are a member of', function () {
    $user = User::factory()->create();
    $ownedProject = Project::factory()->create(['owner_id' => $user->id, 'name' => 'My Owned Project']);
    $memberProject = Project::factory()->create(['name' => 'Member Project']);
    $memberProject->members()->attach($user);
    $otherProject = Project::factory()->create(['name' => 'Secret Project']);

    $this->actingAs($user)
        ->get(route('projects.index'))
        ->assertSee('My Owned Project')
        ->assertSee('Member Project')
        ->assertDontSee('Secret Project');
});

test('an admin sees all projects', function () {
    $admin = User::factory()->admin()->create();
    $project = Project::factory()->create(['name' => 'Any Project']);

    $this->actingAs($admin)
        ->get(route('projects.index'))
        ->assertSee('Any Project');
});

test('the page shows an empty state when user has no projects', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('projects.index'))
        ->assertSee('No projects');
});

test('the page shows the new project button', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('projects.index'))
        ->assertSee('New Project');
});
