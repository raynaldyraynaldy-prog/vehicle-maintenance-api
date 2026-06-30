<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaintenanceRecordResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'vehicle_id' => $this->vehicle_id,
            'maintenance_date' => $this->maintenance_date?->toDateString(),
            'maintenance_type' => $this->maintenance_type,
            'description' => $this->description,
            'cost' => $this->cost,
            'odometer' => $this->odometer,
            'next_service_date' => $this->next_service_date?->toDateString(),
            'vehicle' => $this->whenLoaded(
                'vehicle',
                fn () => (new VehicleResource($this->vehicle))->resolve(),
            ),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
