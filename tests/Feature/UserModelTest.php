<?php

use App\Models\User;

test('a user can be created via factory with all fields set', function () {
    $user = User::factory()->create();

    expect($user)->toBeInstanceOf(User::class)
        ->and($user->username)->not->toBeNull()
        ->and($user->surname)->not->toBeNull()
        ->and($user->forenames)->not->toBeNull()
        ->and($user->is_staff)->toBeTrue()
        ->and($user->is_admin)->toBeFalse();
});

test('an admin user can be created via factory', function () {
    $admin = User::factory()->admin()->create();

    expect($admin->is_admin)->toBeTrue();
});

test('is_staff and is_admin are cast to booleans', function () {
    $user = User::factory()->create();

    expect($user->is_staff)->toBeBool()
        ->and($user->is_admin)->toBeBool();
});
