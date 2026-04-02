<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

test('the dashboard renders for an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Dashboard');
});

test('the dashboard shows tasks assigned to the current user', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->members()->attach($user);
    $myTask = Task::factory()->create(['project_id' => $project->id, 'assignee_id' => $user->id, 'title' => 'My Important Task']);
    $otherTask = Task::factory()->create(['project_id' => $project->id, 'title' => 'Someone Elses Task']);

    $this->actingAs($user)
        ->get(route('home'))
        ->assertSee('My Important Task')
        ->assertDontSee('Someone Elses Task');
});

test('the dashboard shows empty state when user has no tasks', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('home'))
        ->assertSee('No tasks assigned to you');
});

test('an admin sees the project overview cards', function () {
    $admin = User::factory()->admin()->create();
    Project::factory()->active()->create(['rag_status' => 'red']);
    Project::factory()->active()->create(['rag_status' => 'green']);

    $this->actingAs($admin)
        ->get(route('home'))
        ->assertSee('Active Projects')
        ->assertSee('at risk');
});

test('a non-admin does not see the overview cards', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('home'))
        ->assertDontSee('Active Projects');
});
