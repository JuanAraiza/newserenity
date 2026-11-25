<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PropertyMaintenancePlan extends Model
{
    use HasFactory;

    public const TYPE_PREVENTIVE = 'preventive';

    public const TYPE_CORRECTIVE = 'corrective';

    public const TYPE_INSPECTION = 'inspection';

    protected $fillable = [
        'property_id',
        'assigned_staff_id',
        'title',
        'maintenance_type',
        'frequency_days',
        'next_due_date',
        'last_completed_at',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'frequency_days' => 'integer',
            'next_due_date' => 'date',
            'last_completed_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public static function typeOptions(): array
    {
        return [
            self::TYPE_PREVENTIVE => 'Preventivo',
            self::TYPE_CORRECTIVE => 'Correctivo',
            self::TYPE_INSPECTION => 'Inspección',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(MaintenanceStaff::class, 'assigned_staff_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PropertyMaintenanceLog::class);
    }
}
