<?php

namespace Tests\Feature;

use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceRecordApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_crud_maintenance_record(): void
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->for($user)->create();
        $token = auth('api')->login($user);

        $created = $this->withToken($token)
            ->postJson('/api/maintenance-records', [
                'vehicle_id' => $vehicle->id,
                'maintenance_date' => now()->toDateString(),
                'maintenance_type' => 'oil_change',
                'description' => 'Ganti oli mesin dan filter.',
                'cost' => 350000,
                'odometer' => 25000,
                'next_service_date' => now()->addMonths(6)->toDateString(),
            ]);

        $recordId = $created
            ->assertCreated()
            ->assertJsonPath('data.vehicle.id', $vehicle->id)
            ->json('data.id');

        $this->withToken($token)
            ->getJson("/api/maintenance-records?vehicle_id={$vehicle->id}")
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)
            ->putJson("/api/maintenance-records/{$recordId}", [
                'vehicle_id' => $vehicle->id,
                'maintenance_date' => now()->toDateString(),
                'maintenance_type' => 'routine_service',
                'description' => 'Servis berkala lengkap.',
                'cost' => 500000,
                'odometer' => 25500,
                'next_service_date' => now()->addMonths(6)->toDateString(),
            ])
            ->assertOk()
            ->assertJsonPath('data.maintenance_type', 'routine_service');

        $this->withToken($token)
            ->deleteJson("/api/maintenance-records/{$recordId}")
            ->assertOk();

        $this->assertDatabaseMissing('maintenance_records', ['id' => $recordId]);
    }

    public function test_user_cannot_create_record_for_another_users_vehicle(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $vehicle = Vehicle::factory()->for($owner)->create();
        $token = auth('api')->login($otherUser);

        $this->withToken($token)
            ->postJson('/api/maintenance-records', [
                'vehicle_id' => $vehicle->id,
                'maintenance_date' => now()->toDateString(),
                'maintenance_type' => 'inspection',
                'description' => 'Pemeriksaan kendaraan.',
                'cost' => 100000,
            ])
            ->assertForbidden();
    }

    public function test_index_only_returns_authenticated_users_records(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        MaintenanceRecord::factory()
            ->for(Vehicle::factory()->for($user))
            ->create();
        MaintenanceRecord::factory()
            ->for(Vehicle::factory()->for($otherUser))
            ->create();
        $token = auth('api')->login($user);

        $this->withToken($token)
            ->getJson('/api/maintenance-records')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
