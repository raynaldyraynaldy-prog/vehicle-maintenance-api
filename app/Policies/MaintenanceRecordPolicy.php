<?php

namespace App\Policies;

use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;

class MaintenanceRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, MaintenanceRecord $maintenanceRecord): bool
    {
        return $maintenanceRecord->vehicle->user_id === $user->id;
    }

    public function create(User $user, Vehicle $vehicle): bool
    {
        return $vehicle->user_id === $user->id;
    }

    public function update(User $user, MaintenanceRecord $maintenanceRecord): bool
    {
        return $maintenanceRecord->vehicle->user_id === $user->id;
    }

    public function delete(User $user, MaintenanceRecord $maintenanceRecord): bool
    {
        return $maintenanceRecord->vehicle->user_id === $user->id;
    }
}
