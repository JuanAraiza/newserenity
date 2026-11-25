<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyAvailability;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPropertyAvailabilityFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_rentals_index_excludes_properties_with_overlapping_availability_blocks(): void
    {
        $blockedProperty = Property::query()->create([
            'name' => 'Villa ocupada',
            'slug' => 'villa-ocupada',
            'is_published' => true,
        ]);

        $availableProperty = Property::query()->create([
            'name' => 'Villa disponible',
            'slug' => 'villa-disponible',
            'is_published' => true,
        ]);

        PropertyAvailability::query()->create([
            'property_id' => $blockedProperty->id,
            'start_date' => '2026-08-10',
            'end_date' => '2026-08-20',
            'title' => 'Reservada',
            'type' => 'reservada',
            'is_active' => true,
        ]);

        $response = $this->get(route('properties.index', [
            'check_in' => '2026-08-12',
            'check_out' => '2026-08-15',
        ]));

        $response->assertOk();
        $response->assertSeeText('Villa disponible');
        $response->assertDontSeeText('Villa ocupada');
    }

    public function test_rentals_index_shows_long_term_badge_only_for_long_term_properties(): void
    {
        Property::query()->create([
            'name' => 'Villa long term',
            'slug' => 'villa-long-term',
            'is_published' => true,
            'is_long_term' => true,
        ]);

        Property::query()->create([
            'name' => 'Villa vacacional',
            'slug' => 'villa-vacacional',
            'is_published' => true,
            'is_long_term' => false,
        ]);

        $response = $this->get(route('properties.index'));

        $response->assertOk();
        $response->assertSeeText('Villa long term');
        $response->assertSeeText('Long term');
        $response->assertSeeText('Villa vacacional');
    }
}
