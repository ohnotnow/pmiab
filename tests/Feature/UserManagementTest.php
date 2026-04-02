<?php

use App\Livewire\UserIndex;
use App\Models\User;
use Livewire\Livewire;

test('only admins can access the users page', function () {
    $user = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
});

test('an admin can create a new user', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(UserIndex::class)
        ->set('userForm.username', 'newuser')
        ->set('userForm.forenames', 'New')
        ->set('userForm.surname', 'User')
        ->set('userForm.email', 'newuser@example.test')
        ->set('userForm.password', 'secretpassword')
        ->call('createUser')
        ->assertHasNoErrors();

    expect(User::where('username', 'newuser')->exists())->toBeTrue();
});
