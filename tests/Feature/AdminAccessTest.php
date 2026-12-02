<?php

use App\Models\User;

it('redirects guests to the login page for protected pages', function (string $routeName) {
    $this->get(route($routeName))->assertRedirect(route('login'));
})->with([
    'dashboard',
    'guests.index',
    'guests.check-out.index',
    'guests.export',
]);

it('forbids non admin users from opening protected pages', function (string $routeName) {
    $user = User::factory()->staff()->create();

    $this->actingAs($user)->get(route($routeName))->assertForbidden();
})->with([
    'dashboard',
    'guests.index',
    'guests.check-out.index',
    'guests.export',
]);

test('an admin can log in through the admin login form', function () {
    $user = User::factory()->create();

    $response = $this->post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('a non admin account is rejected by the admin login form', function () {
    $user = User::factory()->staff()->create();

    $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('admin.login'));
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('an admin can log out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('admin.logout'))
        ->assertRedirect(route('check-in.create'));

    $this->assertGuest();
});
