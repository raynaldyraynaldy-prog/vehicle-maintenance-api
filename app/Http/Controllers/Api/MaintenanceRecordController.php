<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaintenanceRecordRequest;
use App\Http\Requests\UpdateMaintenanceRecordRequest;
use App\Http\Resources\MaintenanceRecordResource;
use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MaintenanceRecordController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', MaintenanceRecord::class);

        $records = MaintenanceRecord::query()
            ->with('vehicle')
            ->whereHas(
                'vehicle',
                fn ($query) => $query->where('user_id', $request->user('api')->id)
            )
            ->when(
                $request->filled('vehicle_id'),
                fn ($query) => $query->where('vehicle_id', $request->input('vehicle_id'))
            )
            ->latest('maintenance_date')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Maintenance records retrieved successfully.',
            'data' => MaintenanceRecordResource::collection($records)->resolve($request),
        ]);
    }

    public function store(StoreMaintenanceRecordRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        Gate::authorize('create', [MaintenanceRecord::class, $vehicle]);

        unset($validated['vehicle_id']);
        $record = $vehicle->maintenanceRecords()->create($validated);
        $record->load('vehicle');

        return response()->json([
            'success' => true,
            'message' => 'Maintenance record created successfully.',
            'data' => (new MaintenanceRecordResource($record))->resolve($request),
        ], 201);
    }

    public function show(
        Request $request,
        MaintenanceRecord $maintenanceRecord,
    ): JsonResponse {
        Gate::authorize('view', $maintenanceRecord);
        $maintenanceRecord->load('vehicle');

        return response()->json([
            'success' => true,
            'message' => 'Maintenance record retrieved successfully.',
            'data' => (new MaintenanceRecordResource($maintenanceRecord))->resolve($request),
        ]);
    }

    public function update(
        UpdateMaintenanceRecordRequest $request,
        MaintenanceRecord $maintenanceRecord,
    ): JsonResponse {
        Gate::authorize('update', $maintenanceRecord);

        $validated = $request->validated();
        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        Gate::authorize('create', [MaintenanceRecord::class, $vehicle]);

        $maintenanceRecord->vehicle()->associate($vehicle);
        unset($validated['vehicle_id']);
        $maintenanceRecord->fill($validated)->save();
        $maintenanceRecord->load('vehicle');

        return response()->json([
            'success' => true,
            'message' => 'Maintenance record updated successfully.',
            'data' => (new MaintenanceRecordResource($maintenanceRecord))->resolve($request),
        ]);
    }

    public function destroy(MaintenanceRecord $maintenanceRecord): JsonResponse
    {
        Gate::authorize('delete', $maintenanceRecord);
        $maintenanceRecord->delete();

        return response()->json([
            'success' => true,
            'message' => 'Maintenance record deleted successfully.',
            'data' => null,
        ]);
    }
}
