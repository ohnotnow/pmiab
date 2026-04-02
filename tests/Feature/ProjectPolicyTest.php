<?php

use App\Models\Project;
use App\Models\User;

test('an admin can view any project', function () {
    $admin = User::factory()->admin()->create();
    $project = Project::factory()->create();

    expect($admin->can('view', $project))->toBeTrue();
});

test('a project owner can view their project', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    expect($owner->can('view', $project))->toBeTrue();
});

test('a project member can view the project', function () {
    $member = User::factory()->create();
    $project = Project::factory()->create();
    $project->members()->attach($member);

    expect($member->can('view', $project))->toBeTrue();
});

test('a non-member cannot view a project', function () {
    $outsider = User::factory()->create();
    $project = Project::factory()->create();

    expect($outsider->can('view', $project))->toBeFalse();
});

test('an admin can update and delete any project', function () {
    $admin = User::factory()->admin()->create();
    $project = Project::factory()->create();

    expect($admin->can('update', $project))->toBeTrue()
        ->and($admin->can('delete', $project))->toBeTrue();
});

test('a project owner can update and delete their project', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    expect($owner->can('update', $project))->toBeTrue()
        ->and($owner->can('delete', $project))->toBeTrue();
});

test('a member cannot update or delete a project', function () {
    $member = User::factory()->create();
    $project = Project::factory()->create();
    $project->members()->attach($member);

    expect($member->can('update', $project))->toBeFalse()
        ->and($member->can('delete', $project))->toBeFalse();
});

test('any authenticated user can create a project', function () {
    $user = User::factory()->create();

    expect($user->can('create', Project::class))->toBeTrue();
});
