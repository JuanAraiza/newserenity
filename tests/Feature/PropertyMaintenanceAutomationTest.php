<?php

namespace Tests\Feature;

use App\Models\MaintenanceStaff;
use App\Models\Property;
use App\Models\PropertyMaintenanceLog;
use App\Models\PropertyMaintenancePlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyMaintenanceAutomationTest extends TestCase
{
    use RefreshDatabase;

    public function test_completed_maintenance_log_updates_plan_dates(): void
    {
        $property = Property::query()->create([
            'name' => 'Villa mantenimiento',
            'slug' => 'villa-mantenimiento',
            'is_published' => true,
        ]);

        $staff = MaintenanceStaff::query()->create([
            'name' => 'Técnico 1',
            'is_active' => true,
        ]);

        $plan = PropertyMaintenancePlan::query()->create([
            'property_id' => $property->id,
            'assigned_staff_id' => $staff->id,
            'title' => 'Mantenimiento preventivo A/C',
            'maintenance_type' => PropertyMaintenancePlan::TYPE_PREVENTIVE,
            'frequency_days' => 30,
            'next_due_date' => '2026-03-01',
            'is_active' => true,
        ]);

        PropertyMaintenanceLog::query()->create([
            'property_id' => $property->id,
            'property_maintenance_plan_id' => $plan->id,
            'maintenance_staff_id' => $staff->id,
            'maintenance_date' => '2026-03-10',
            'status' => PropertyMaintenanceLog::STATUS_COMPLETED,
            'repair_title' => 'Limpieza de filtros',
            'work_description' => 'Se limpian filtros y se verifica presión.',
        ]);

        $plan->refresh();

        $this->assertSame('2026-03-10', $plan->last_completed_at?->toDateString());
        $this->assertSame('2026-04-09', $plan->next_due_date?->toDateString());
    }
}
