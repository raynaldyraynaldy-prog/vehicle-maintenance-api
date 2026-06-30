<?php

namespace App\Http\Requests;

class UpdateMaintenanceRecordRequest extends StoreMaintenanceRecordRequest
{
    public function authorize(): bool
    {
        return true;
    }
}
