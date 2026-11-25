<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyMaintenanceLog extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    protected static function booted(): void
    {
        static::saved(function (self $log): void {
            if (! $log->propertyMaintenancePlan || $log->status !== self::STATUS_COMPLETED) {
                return;
            }

            $plan = $log->propertyMaintenancePlan;
            $plan->last_completed_at = $log->maintenance_date;

            if ($plan->frequency_days) {
                $plan->next_due_date = $log->maintenance_date->copy()->addDays($plan->frequency_days);
            }

            $plan->save();
        });
    }

    protected $fillable = [
        'property_id',
        'property_maintenance_plan_id',
        'maintenance_staff_id',
        'maintenance_date',
        'status',
        'repair_title',
        'work_description',
        'materials_used',
        'cost',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Pendiente',
            self::STATUS_IN_PROGRESS => 'En progreso',
            self::STATUS_COMPLETED => 'Completado',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function propertyMaintenancePlan(): BelongsTo
    {
        return $this->belongsTo(PropertyMaintenancePlan::class);
    }

    public function maintenanceStaff(): BelongsTo
    {
        return $this->belongsTo(MaintenanceStaff::class);
    }
}
