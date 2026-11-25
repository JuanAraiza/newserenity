<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyAvailability;
use App\Models\PropertyRate;
use App\Models\RateRestriction;
use App\Models\RateSeason;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPropertyDetailModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_property_detail_displays_rates_restrictions_and_availability(): void
    {
        $property = Property::query()->create([
            'name' => 'Villa módulo público',
            'slug' => 'villa-modulo-publico',
            'is_published' => true,
            'show_availability' => true,
        ]);

        $season = RateSeason::query()->create([
            'name' => 'Temporada Alta',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        PropertyRate::query()->create([
            'property_id' => $property->id,
            'rate_season_id' => $season->id,
            'daily_rate' => 250,
            'weekly_rate' => 1500,
            'monthly_rate' => 5200,
            'minimum_nights' => 3,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $restriction = RateRestriction::query()->create([
            'name' => 'No mascotas',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $property->rateRestrictions()->attach($restriction->id);

        PropertyAvailability::query()->create([
            'property_id' => $property->id,
            'start_date' => '2026-07-01',
            'end_date' => '2026-07-10',
            'title' => 'Reservada',
            'type' => 'reservada',
            'is_active' => true,
        ]);

        $response = $this->get(route('properties.show', $property->slug));

        $response->assertOk();
        $response->assertSeeText('Tarifas');
        $response->assertSeeText('Temporada Alta');
        $response->assertSeeText('Restricciones');
        $response->assertSeeText('No mascotas');
        $response->assertSeeText('Disponibilidad');
        $response->assertSeeText('Reservada');
    }
}
