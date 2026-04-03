<?php

use App\Livewire\MemberPicker;
use App\Models\Task;
use App\Models\User;
use Livewire\Livewire;

test('member picker displays users with workload counts', function () {
    $user = User::factory()->create(['forenames' => 'Alice', 'surname' => 'Smith']);
    Task::factory()->create(['assignee_id' => $user->id, 'status' => 'in_progress']);
    Task::factory()->create(['assignee_id' => $user->id, 'status' => 'todo']);
    Task::factory()->create(['assignee_id' => $user->id, 'status' => 'backlog']);

    Livewire::test(MemberPicker::class)
        ->assertSee('Alice Smith')
        ->assertSee('1 Ongoing')
        ->assertSee('2 Upcoming');
});

test('member picker filters users by search term', function () {
    User::factory()->create(['forenames' => 'Alice', 'surname' => 'Smith']);
    User::factory()->create(['forenames' => 'Bob', 'surname' => 'Jones']);

    Livewire::test(MemberPicker::class)
        ->assertSee('Alice Smith')
        ->assertSee('Bob Jones')
        ->set('search', 'Ali')
        ->assertSee('Alice Smith')
        ->assertDontSee('Bob Jones');
});
