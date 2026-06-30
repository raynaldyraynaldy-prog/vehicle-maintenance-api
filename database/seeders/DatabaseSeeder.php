<?php

namespace Database\Seeders;

use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        Vehicle::factory(2)
            ->for($user)
            ->create()
            ->each(function (Vehicle $vehicle): void {
                MaintenanceRecord::factory(3)->for($vehicle)->create();
            });
    }
}
