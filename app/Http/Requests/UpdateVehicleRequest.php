<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'license_plate' => strtoupper(trim((string) $this->input('license_plate'))),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $vehicle = $this->route('vehicle');
        $vehicleId = $vehicle instanceof Vehicle ? $vehicle->id : $vehicle;
        $userId = $this->user('api')?->getAuthIdentifier();

        return [
            'name' => ['required', 'string', 'max:100'],
            'vehicle_type' => ['required', Rule::in(['car', 'motorcycle'])],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'license_plate' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vehicles', 'license_plate')
                    ->where(fn (Builder $query) => $query->where('user_id', $userId))
                    ->ignore($vehicleId),
            ],
            'production_year' => [
                'nullable',
                'integer',
                'min:1900',
                'max:'.(now()->year + 1),
            ],
        ];
    }
}
