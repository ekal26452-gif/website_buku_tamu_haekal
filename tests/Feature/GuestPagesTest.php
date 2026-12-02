<?php

use App\Models\Guest;
use App\Models\User;

test('the public check in page can be rendered', function () {
    $this->get(route('check-in.create'))
        ->assertOk()
        ->assertSee('Check-in sekarang');
});

it('renders every admin guest page', function (string $routeName) {
    $guest = Guest::factory()->checkedIn()->create(['name' => 'Tamu Contoh']);
    $user = User::factory()->create();
    $parameters = in_array($routeName, ['guests.show', 'guests.edit'], true) ? [$guest] : [];

    $this->actingAs($user)
        ->get(route($routeName, $parameters))
        ->assertOk();
})->with([
    'guests.index',
    'guests.create',
    'guests.show',
    'guests.edit',
    'guests.report',
    'guests.check-out.index',
    'dashboard',
]);

test('the guest list and report apply the requested filters', function () {
    $matching = Guest::factory()->checkedIn()->create([
        'name' => 'Tamu Nusantara',
        'organization' => 'SMK Nusantara',
        'check_in_at' => now(),
    ]);
    $other = Guest::factory()->checkedOut()->create([
        'name' => 'Tamu Mutiara',
        'organization' => 'SMA Mutiara',
        'check_in_at' => now()->subDays(10),
    ]);

    $filters = [
        'search' => 'nusantara',
        'status' => Guest::STATUS_CHECKED_IN,
        'date_from' => now()->toDateString(),
        'date_to' => now()->toDateString(),
    ];

    $this->actingAs(User::factory()->create())
        ->get(route('guests.index', $filters))
        ->assertOk()
        ->assertSee($matching->name)
        ->assertDontSee($other->name);

    $this->actingAs(User::factory()->create())
        ->get(route('guests.report', $filters))
        ->assertOk()
        ->assertSee($matching->name)
        ->assertDontSee($other->name);
});
