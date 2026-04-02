<?php

use App\Enums\ProjectStatus;
use App\Enums\RagStatus;
use App\Models\Project;
use App\Models\User;

test('a project can be created via factory', function () {
    $project = Project::factory()->create();

    expect($project)->toBeInstanceOf(Project::class)
        ->and($project->name)->not->toBeNull()
        ->and($project->code)->not->toBeNull()
        ->and($project->status)->toBe(ProjectStatus::Draft)
        ->and($project->rag_status)->toBe(RagStatus::Green);
});

test('a project belongs to an owner', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    expect($project->owner->id)->toBe($owner->id);
});

test('a project can have members', function () {
    $project = Project::factory()->create();
    $member = User::factory()->create();

    $project->members()->attach($member);

    expect($project->members)->toHaveCount(1)
        ->and($project->members->first()->id)->toBe($member->id);
});

test('a user can access their owned projects', function () {
    $owner = User::factory()->create();
    Project::factory()->count(2)->create(['owner_id' => $owner->id]);

    expect($owner->ownedProjects)->toHaveCount(2);
});

test('a user can access projects they are a member of', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create();
    $project->members()->attach($user);

    expect($user->projects)->toHaveCount(1);
});

test('hasMember returns true for a project member', function () {
    $project = Project::factory()->create();
    $member = User::factory()->create();
    $nonMember = User::factory()->create();

    $project->members()->attach($member);

    expect($project->hasMember($member))->toBeTrue()
        ->and($project->hasMember($nonMember))->toBeFalse();
});

test('isOwnedBy returns true for the project owner', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    expect($project->isOwnedBy($owner))->toBeTrue()
        ->and($project->isOwnedBy($other))->toBeFalse();
});

test('isOverdue returns true when target date is past and project is not completed or cancelled', function () {
    $overdueProject = Project::factory()->create([
        'status' => ProjectStatus::Active,
        'target_end_date' => now()->subDay(),
    ]);
    $completedProject = Project::factory()->create([
        'status' => ProjectStatus::Completed,
        'target_end_date' => now()->subDay(),
    ]);
    $futureProject = Project::factory()->create([
        'status' => ProjectStatus::Active,
        'target_end_date' => now()->addMonth(),
    ]);
    $noDateProject = Project::factory()->create([
        'status' => ProjectStatus::Active,
        'target_end_date' => null,
    ]);

    expect($overdueProject->isOverdue())->toBeTrue()
        ->and($completedProject->isOverdue())->toBeFalse()
        ->and($futureProject->isOverdue())->toBeFalse()
        ->and($noDateProject->isOverdue())->toBeFalse();
});

test('forUser scope returns correct projects for different user roles', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->create();
    $member = User::factory()->create();
    $outsider = User::factory()->create();

    $ownedProject = Project::factory()->create(['owner_id' => $owner->id]);
    $memberProject = Project::factory()->create();
    $memberProject->members()->attach($member);
    $otherProject = Project::factory()->create();

    // Admin sees all
    expect(Project::forUser($admin)->count())->toBe(3);

    // Owner sees their own project
    expect(Project::forUser($owner)->pluck('id'))->toContain($ownedProject->id);

    // Member sees projects they're on
    expect(Project::forUser($member)->pluck('id'))->toContain($memberProject->id);

    // Outsider sees nothing
    expect(Project::forUser($outsider)->count())->toBe(0);
});
