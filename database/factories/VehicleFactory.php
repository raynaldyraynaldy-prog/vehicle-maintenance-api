<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Vehicle> */
class VehicleFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement(['Kendaraan Harian', 'Mobil Keluarga', 'Motor Kerja']),
            'vehicle_type' => fake()->randomElement(['car', 'motorcycle']),
            'brand' => fake()->randomElement(['Toyota', 'Honda', 'Yamaha', 'Suzuki']),
            'model' => fake()->word(),
            'license_plate' => 'DD '.fake()->unique()->numberBetween(1000, 9999).' XX',
            'production_year' => fake()->numberBetween(2000, now()->year),
        ];
    }
}
