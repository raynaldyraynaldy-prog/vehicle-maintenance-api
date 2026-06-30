<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Http\Resources\VehicleResource;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class VehicleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Vehicle::class);

        $vehicles = $request->user('api')
            ->vehicles()
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Vehicles retrieved successfully.',
            'data' => VehicleResource::collection($vehicles)->resolve($request),
        ]);
    }

    public function store(StoreVehicleRequest $request): JsonResponse
    {
        Gate::authorize('create', Vehicle::class);

        $vehicle = $request->user('api')
            ->vehicles()
            ->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle created successfully.',
            'data' => (new VehicleResource($vehicle))->resolve($request),
        ], 201);
    }

    public function show(Request $request, Vehicle $vehicle): JsonResponse
    {
        Gate::authorize('view', $vehicle);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle retrieved successfully.',
            'data' => (new VehicleResource($vehicle))->resolve($request),
        ]);
    }

    public function update(
        UpdateVehicleRequest $request,
        Vehicle $vehicle,
    ): JsonResponse {
        Gate::authorize('update', $vehicle);
        $vehicle->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Vehicle updated successfully.',
            'data' => (new VehicleResource($vehicle->refresh()))->resolve($request),
        ]);
    }

    public function destroy(Vehicle $vehicle): JsonResponse
    {
        Gate::authorize('delete', $vehicle);
        $vehicle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vehicle deleted successfully.',
            'data' => null,
        ]);
    }
}
