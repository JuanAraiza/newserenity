<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyAvailability;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PropertyAvailabilityOverlapTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_prevents_creating_overlapping_availability_ranges(): void
    {
        $property = Property::query()->create([
            'name' => 'Casa disponibilidad',
            'slug' => 'casa-disponibilidad',
        ]);

        PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-03-10',
            'end_date' => '2026-03-20',
            'title' => 'Bloque inicial',
            'type' => 'reservada',
            'is_active' => true,
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('El rango de fechas se traslapa con otra disponibilidad de esta propiedad.');

        PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-03-15',
            'end_date' => '2026-03-25',
            'title' => 'Bloque conflictivo',
            'type' => 'reservada',
            'is_active' => true,
        ]);
    }

    public function test_it_prevents_updating_an_availability_when_it_creates_overlap(): void
    {
        $property = Property::query()->create([
            'name' => 'Casa edición disponibilidad',
            'slug' => 'casa-edicion-disponibilidad',
        ]);

        $first = PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-04-01',
            'end_date' => '2026-04-05',
            'title' => 'Bloque A',
            'type' => 'reservada',
            'is_active' => true,
        ]);

        $second = PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-04-10',
            'end_date' => '2026-04-15',
            'title' => 'Bloque B',
            'type' => 'reservada',
            'is_active' => true,
        ]);

        $this->expectException(ValidationException::class);

        $second->update([
            'start_date' => '2026-04-04',
            'end_date' => '2026-04-12',
        ]);

        $first->refresh();
        $second->refresh();

        $this->assertSame('2026-04-10', $second->start_date->toDateString());
    }

    public function test_it_prevents_end_date_before_start_date(): void
    {
        $property = Property::query()->create([
            'name' => 'Casa fechas inválidas',
            'slug' => 'casa-fechas-invalidas',
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('La fecha de fin debe ser mayor o igual a la fecha de inicio.');

        PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-05-20',
            'end_date' => '2026-05-10',
            'title' => 'Rango inválido',
            'type' => 'bloqueada',
            'is_active' => true,
        ]);
    }

    public function test_it_allows_non_overlapping_ranges(): void
    {
        $property = Property::query()->create([
            'name' => 'Casa sin conflicto',
            'slug' => 'casa-sin-conflicto',
        ]);

        PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-10',
            'title' => 'Bloque 1',
            'type' => 'reservada',
            'is_active' => true,
        ]);

        PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-06-11',
            'end_date' => '2026-06-20',
            'title' => 'Bloque 2',
            'type' => 'reservada',
            'is_active' => true,
        ]);

        $this->assertSame(2, PropertyAvailability::query()->where('property_id', $property->id)->count());
    }
}
