<?php

namespace Tests\Feature;

use App\Filament\Widgets\MaintenanceDueOverview;
use App\Models\Property;
use App\Models\PropertyMaintenancePlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class MaintenanceDueOverviewWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_displays_due_counts_for_overdue_and_7_15_30_days_windows(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $property = Property::query()->create([
            'name' => 'Villa alertas mantenimiento',
            'slug' => 'villa-alertas-mantenimiento',
            'is_published' => true,
        ]);

        Carbon::setTestNow('2026-03-01 10:00:00');

        PropertyMaintenancePlan::query()->create([
            'property_id' => $property->id,
            'title' => 'Plan vencido',
            'maintenance_type' => 'preventive',
            'next_due_date' => '2026-02-25',
            'is_active' => true,
        ]);

        PropertyMaintenancePlan::query()->create([
            'property_id' => $property->id,
            'title' => 'Plan 5 días',
            'maintenance_type' => 'preventive',
            'next_due_date' => '2026-03-06',
            'is_active' => true,
        ]);

        PropertyMaintenancePlan::query()->create([
            'property_id' => $property->id,
            'title' => 'Plan 12 días',
            'maintenance_type' => 'preventive',
            'next_due_date' => '2026-03-13',
            'is_active' => true,
        ]);

        PropertyMaintenancePlan::query()->create([
            'property_id' => $property->id,
            'title' => 'Plan 25 días',
            'maintenance_type' => 'preventive',
            'next_due_date' => '2026-03-26',
            'is_active' => true,
        ]);

        Livewire::test(MaintenanceDueOverview::class)
            ->assertSee('Vencidos')
            ->assertSee('Próximos 7 días')
            ->assertSee('Próximos 15 días')
            ->assertSee('Próximos 30 días')
            ->assertSee('1')
            ->assertSee('2')
            ->assertSee('3');

        Carbon::setTestNow();
    }
}
