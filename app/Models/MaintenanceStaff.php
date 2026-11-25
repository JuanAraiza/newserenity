<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceStaff extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'phone',
        'email',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function plans(): HasMany
    {
        return $this->hasMany(PropertyMaintenancePlan::class, 'assigned_staff_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PropertyMaintenanceLog::class, 'maintenance_staff_id');
    }
}
