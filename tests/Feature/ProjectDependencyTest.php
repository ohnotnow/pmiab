<?php

use App\Models\Project;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('a project can have blocked-by dependencies', function () {
    $user = User::factory()->create();
    $projectA = Project::factory()->create(['owner_id' => $user->id, 'name' => 'Project A']);
    $projectB = Project::factory()->create(['owner_id' => $user->id, 'name' => 'Project B']);

    $projectA->blockedBy()->attach($projectB);

    expect($projectA->blockedBy)->toHaveCount(1);
    expect($projectA->blockedBy->first()->name)->toBe('Project B');
    expect($projectB->blocking)->toHaveCount(1);
    expect($projectB->blocking->first()->name)->toBe('Project A');
});

test('isBlocked returns true when a blocking project is active', function () {
    $user = User::factory()->create();
    $blocked = Project::factory()->active()->create(['owner_id' => $user->id]);
    $blocker = Project::factory()->active()->create(['owner_id' => $user->id]);

    $blocked->blockedBy()->attach($blocker);

    expect($blocked->isBlocked())->toBeTrue();
});

test('isBlocked returns false when all blocking projects are completed', function () {
    $user = User::factory()->create();
    $blocked = Project::factory()->active()->create(['owner_id' => $user->id]);
    $blocker = Project::factory()->create(['owner_id' => $user->id, 'status' => 'completed']);

    $blocked->blockedBy()->attach($blocker);

    expect($blocked->isBlocked())->toBeFalse();
});

test('deleting a project removes its dependency pivot rows', function () {
    $user = User::factory()->create();
    $projectA = Project::factory()->create(['owner_id' => $user->id]);
    $projectB = Project::factory()->create(['owner_id' => $user->id]);

    $projectA->blockedBy()->attach($projectB);

    $projectB->delete();

    expect($projectA->fresh()->blockedBy)->toHaveCount(0);
});

test('the project API resource includes is_blocked', function () {
    $user = User::factory()->create();
    $blocked = Project::factory()->active()->create(['owner_id' => $user->id]);
    $blocker = Project::factory()->active()->create(['owner_id' => $user->id]);
    $blocked->blockedBy()->attach($blocker);

    Sanctum::actingAs($user);

    $this->getJson("/api/v1/projects/{$blocked->id}")
        ->assertOk()
        ->assertJsonFragment(['is_blocked' => true]);
});
