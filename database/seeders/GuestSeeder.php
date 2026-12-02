<?php

namespace Database\Seeders;

use App\Models\Guest;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuestSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Guest::factory()->count(3)->checkedIn()->create([
            'check_in_at' => now()->subHours(2),
        ]);

        Guest::factory()->count(5)->checkedIn()->create();

        Guest::factory()->count(12)->checkedOut()->create();
    }
}
