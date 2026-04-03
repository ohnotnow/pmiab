<?php

use App\Mail\ProjectEndedMail;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

test('an email is sent to members when a project is completed', function () {
    Mail::fake();

    $owner = User::factory()->create();
    $member = User::factory()->create();
    $project = Project::factory()->active()->create(['owner_id' => $owner->id]);
    $project->members()->attach($member);

    $project->update(['status' => 'completed']);

    Mail::assertQueued(ProjectEndedMail::class, fn ($mail) => $mail->hasTo($owner->email));
    Mail::assertQueued(ProjectEndedMail::class, fn ($mail) => $mail->hasTo($member->email));
});

test('no email is sent for non-ending status changes', function () {
    Mail::fake();

    $project = Project::factory()->create(['status' => 'draft']);
    $project->update(['status' => 'active']);

    Mail::assertNotQueued(ProjectEndedMail::class);
});

test('actual_end_date is set automatically when project is completed', function () {
    Mail::fake();

    $project = Project::factory()->active()->create(['actual_end_date' => null]);
    $project->update(['status' => 'completed']);

    expect($project->fresh()->actual_end_date)->not->toBeNull();
});

test('an email is sent to members when a project is cancelled', function () {
    Mail::fake();

    $owner = User::factory()->create();
    $member = User::factory()->create();
    $project = Project::factory()->active()->create(['owner_id' => $owner->id]);
    $project->members()->attach($member);

    $project->update(['status' => 'cancelled']);

    Mail::assertQueued(ProjectEndedMail::class, fn ($mail) => $mail->hasTo($owner->email));
    Mail::assertQueued(ProjectEndedMail::class, fn ($mail) => $mail->hasTo($member->email));
});
