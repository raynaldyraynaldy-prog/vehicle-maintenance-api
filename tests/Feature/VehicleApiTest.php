<?php

namespace Tests\Feature;

use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_crud_own_vehicle(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $created = $this->withToken($token)->postJson('/api/vehicles', [
            'name' => 'Mobil Keluarga',
            'vehicle_type' => 'car',
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'license_plate' => 'dd 1234 ab',
            'production_year' => 2022,
        ]);

        $vehicleId = $created
            ->assertCreated()
            ->assertJsonPath('data.license_plate', 'DD 1234 AB')
            ->json('data.id');

        $this->withToken($token)
            ->getJson('/api/vehicles')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)
            ->putJson("/api/vehicles/{$vehicleId}", [
                'name' => 'Mobil Utama',
                'vehicle_type' => 'car',
                'brand' => 'Toyota',
                'model' => 'Avanza',
                'license_plate' => 'DD 1234 AB',
                'production_year' => 2022,
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Mobil Utama');

        $this->withToken($token)
            ->deleteJson("/api/vehicles/{$vehicleId}")
            ->assertOk();

        $this->assertDatabaseMissing('vehicles', ['id' => $vehicleId]);
    }

    public function test_user_cannot_access_another_users_vehicle(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $vehicle = Vehicle::factory()->for($owner)->create();
        $token = auth('api')->login($otherUser);

        $this->withToken($token)
            ->getJson("/api/vehicles/{$vehicle->id}")
            ->assertForbidden();
    }

    public function test_deleting_vehicle_cascades_maintenance_records(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();
        MaintenanceRecord::factory()->for($vehicle)->create();
        $token = auth('api')->login($user);

        $this->withToken($token)
            ->deleteJson("/api/vehicles/{$vehicle->id}")
            ->assertOk();

        $this->assertDatabaseCount('maintenance_records', 0);
    }
}
