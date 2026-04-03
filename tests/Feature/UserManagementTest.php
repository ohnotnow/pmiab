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

test('creating a user with missing required fields fails validation', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(UserIndex::class)
        ->set('userForm.username', '')
        ->set('userForm.email', '')
        ->set('userForm.password', '')
        ->call('createUser')
        ->assertHasErrors(['userForm.username', 'userForm.email', 'userForm.password']);

    expect(User::count())->toBe(1); // only the admin
});
