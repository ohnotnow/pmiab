<?php

use App\Livewire\ProjectShow;
use App\Models\Project;
use App\Models\User;

test('a project owner can view their project', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id, 'name' => 'PowerFlex Migration']);

    $this->actingAs($owner)
        ->get(route('projects.show', $project))
        ->assertOk()
        ->assertSee('PowerFlex Migration');
});

test('a non-member cannot view a project', function () {
    $outsider = User::factory()->create();
    $project = Project::factory()->create();

    $this->actingAs($outsider)
        ->get(route('projects.show', $project))
        ->assertForbidden();
});

test('a project owner can delete their project', function () {
    $owner = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);

    Livewire\Livewire::actingAs($owner)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('delete')
        ->assertRedirect(route('projects.index'));

    expect(Project::find($project->id))->toBeNull();
});

test('a member cannot delete a project', function () {
    $member = User::factory()->create();
    $project = Project::factory()->create();
    $project->members()->attach($member);

    Livewire\Livewire::actingAs($member)
        ->test(ProjectShow::class, ['project' => $project])
        ->call('delete')
        ->assertForbidden();

    expect(Project::find($project->id))->not->toBeNull();
});

test('the edit button is visible to the owner but not to a member', function () {
    $owner = User::factory()->create();
    $member = User::factory()->create();
    $project = Project::factory()->create(['owner_id' => $owner->id]);
    $project->members()->attach($member);

    $this->actingAs($owner)
        ->get(route('projects.show', $project))
        ->assertSee('Edit');

    $this->actingAs($member)
        ->get(route('projects.show', $project))
        ->assertDontSee('Edit');
});
