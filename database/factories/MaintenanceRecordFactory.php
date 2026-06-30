<?php

namespace Database\Factories;

use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MaintenanceRecord> */
class MaintenanceRecordFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $maintenanceDate = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'vehicle_id' => Vehicle::factory(),
            'maintenance_date' => $maintenanceDate,
            'maintenance_type' => fake()->randomElement([
                'routine_service',
                'oil_change',
                'repair',
                'inspection',
                'other',
            ]),
            'description' => fake()->sentence(),
            'cost' => fake()->numberBetween(50000, 2500000),
            'odometer' => fake()->numberBetween(1000, 150000),
            'next_service_date' => fake()->optional()->dateTimeBetween(
                $maintenanceDate,
                '+1 year',
            ),
        ];
    }
}
