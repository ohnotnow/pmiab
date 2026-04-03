<?php

use App\Livewire\UserSettings;
use App\Models\User;
use Livewire\Livewire;

test('a user can view the settings page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings'))
        ->assertOk()
        ->assertSee('Settings');
});

test('a user can create an API token', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(UserSettings::class)
        ->set('tokenName', 'My Test Token')
        ->call('createToken')
        ->assertHasNoErrors()
        ->assertSet('tokenName', '')
        ->assertNotSet('newToken', null);

    expect($user->tokens()->where('name', 'My Test Token')->exists())->toBeTrue();
});

test('a user can revoke an API token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Old Token');

    Livewire::actingAs($user)
        ->test(UserSettings::class)
        ->assertSee('Old Token')
        ->call('revokeToken', $token->accessToken->id)
        ->assertDontSee('Old Token');

    expect($user->tokens()->count())->toBe(0);
});

test('creating a token requires a name', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(UserSettings::class)
        ->set('tokenName', '')
        ->call('createToken')
        ->assertHasErrors('tokenName');

    expect($user->tokens()->count())->toBe(0);
});

test('a user cannot revoke another users token', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $token = $other->createToken('Other Token');

    Livewire::actingAs($user)
        ->test(UserSettings::class)
        ->call('revokeToken', $token->accessToken->id);

    expect($other->tokens()->count())->toBe(1);
});

test('an admin can see all users tokens', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->create(['forenames' => 'Bob', 'surname' => 'Jones']);
    $other->createToken('Bob Token');

    Livewire::actingAs($admin)
        ->test(UserSettings::class)
        ->assertSee('Bob Token')
        ->assertSee('Bob Jones');
});

test('an admin can revoke another users token', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->create();
    $token = $other->createToken('Rogue Token');

    Livewire::actingAs($admin)
        ->test(UserSettings::class)
        ->call('revokeToken', $token->accessToken->id);

    expect($other->tokens()->count())->toBe(0);
});

test('the settings page shows API documentation tabs', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(UserSettings::class)
        ->assertSee('API Documentation')
        ->assertSee('Curl')
        ->assertSee('Python')
        ->assertSee('PowerBI');
});
