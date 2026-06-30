<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StoreMaintenanceRecordRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'maintenance_date' => ['required', 'date', 'before_or_equal:today'],
            'maintenance_type' => [
                'required',
                Rule::in([
                    'routine_service',
                    'oil_change',
                    'repair',
                    'inspection',
                    'other',
                ]),
            ],
            'description' => ['required', 'string', 'max:2000'],
            'cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'odometer' => ['nullable', 'integer', 'min:0'],
            'next_service_date' => [
                'nullable',
                'date',
                'after_or_equal:maintenance_date',
            ],
        ];
    }
}
