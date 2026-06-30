<?php

namespace App\Models;

use Database\Factories\MaintenanceRecordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    /** @use HasFactory<MaintenanceRecordFactory> */
    use HasFactory;

    protected $fillable = [
        'maintenance_date',
        'maintenance_type',
        'description',
        'cost',
        'odometer',
        'next_service_date',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
            'next_service_date' => 'date',
            'cost' => 'decimal:2',
            'odometer' => 'integer',
        ];
    }
}
