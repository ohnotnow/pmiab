<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

test('the dashboard renders for an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('home'))
        ->assertOk()
        ->assertSee('My Tasks');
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
