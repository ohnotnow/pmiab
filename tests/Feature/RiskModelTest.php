<?php

use App\Enums\RiskStatus;
use App\Enums\RiskType;
use App\Models\Project;
use App\Models\Risk;
use App\Models\User;

test('a risk can be created via factory', function () {
    $risk = Risk::factory()->create();

    expect($risk)->toBeInstanceOf(Risk::class)
        ->and($risk->title)->not->toBeNull()
        ->and($risk->project)->toBeInstanceOf(Project::class)
        ->and($risk->owner)->toBeInstanceOf(User::class)
        ->and($risk->status)->toBe(RiskStatus::Open)
        ->and($risk->type)->toBe(RiskType::Risk);
});

test('deleting a project cascades to its risks', function () {
    $project = Project::factory()->create();
    Risk::factory()->count(2)->create(['project_id' => $project->id]);

    $project->delete();

    expect(Risk::where('project_id', $project->id)->count())->toBe(0);
});

test('factory states produce correct types and statuses', function () {
    $issue = Risk::factory()->issue()->create();
    $mitigating = Risk::factory()->mitigating()->create();
    $closed = Risk::factory()->closed()->create();

    expect($issue->type)->toBe(RiskType::Issue)
        ->and($mitigating->status)->toBe(RiskStatus::Mitigating)
        ->and($closed->status)->toBe(RiskStatus::Closed);
});
