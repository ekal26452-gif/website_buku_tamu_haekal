<?php

use App\Models\Guest;
use App\Models\User;

test('a visitor can check in with only the required fields', function () {
    $this->travelTo('2026-11-30 10:00:00');

    $response = $this->post(route('check-in.store'), [
        'name' => 'Siti Aminah',
        'purpose' => 'Mengambil rapor',
    ]);

    $response->assertRedirect(route('check-in.create'));
    $this->assertDatabaseHas('guests', [
        'name' => 'Siti Aminah',
        'purpose' => 'Mengambil rapor',
        'organization' => null,
        'phone' => null,
        'host_name' => null,
        'status' => Guest::STATUS_CHECKED_IN,
    ]);

    $guest = Guest::where('name', 'Siti Aminah')->firstOrFail();
    expect($guest->check_in_at->equalTo(now()))->toBeTrue()
        ->and($guest->check_out_at)->toBeNull();
});

test('check in rejects an empty form', function () {
    $response = $this->from(route('check-in.create'))->post(route('check-in.store'), []);

    $response->assertRedirect(route('check-in.create'));
    $response->assertSessionHasErrors(['name', 'purpose']);
    $this->assertDatabaseCount('guests', 0);
});

test('an admin can check out a guest who is still visiting', function () {
    $this->travelTo('2026-11-30 10:00:00');

    $guest = Guest::factory()->checkedIn()->create(['check_in_at' => now()->subHour()]);

    $response = $this->actingAs(User::factory()->create())->post(route('guests.check-out', $guest));

    $response->assertRedirect();
    $guest->refresh();
    expect($guest->status)->toBe(Guest::STATUS_CHECKED_OUT)
        ->and($guest->check_out_at->equalTo(now()))->toBeTrue();
});

test('checking out twice keeps the original check out time', function () {
    $guest = Guest::factory()->checkedOut()->create([
        'check_out_at' => now()->subMinutes(30),
    ]);
    $originalCheckOutAt = $guest->check_out_at;

    $response = $this->actingAs(User::factory()->create())->post(route('guests.check-out', $guest));

    $response->assertRedirect();
    $response->assertSessionHas('error');
    expect($guest->refresh()->check_out_at->equalTo($originalCheckOutAt))->toBeTrue();
});

test('the CSV export contains only guests matching the filters', function () {
    Guest::factory()->create([
        'name' => 'Budi Utama',
        'organization' => 'SMK Nusantara',
        'check_in_at' => now(),
    ]);
    Guest::factory()->checkedOut()->create([
        'name' => 'Andi Kecil',
        'organization' => 'SMA Mutiara',
        'check_in_at' => now()->subDays(10),
    ]);

    $response = $this->actingAs(User::factory()->create())->get(route('guests.export', [
        'search' => 'nusantara',
        'status' => Guest::STATUS_CHECKED_IN,
        'date_from' => now()->toDateString(),
        'date_to' => now()->toDateString(),
    ]));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    expect($response->streamedContent())
        ->toContain('Budi Utama')
        ->not->toContain('Andi Kecil');
});
