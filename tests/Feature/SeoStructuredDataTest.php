<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoStructuredDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_rentals_index_contains_breadcrumbs_structured_data(): void
    {
        $response = $this->get(route('properties.index'));

        $response->assertOk();
        $response->assertSee('"@type":"BreadcrumbList"', false);
        $response->assertSee('"Propiedades en renta"', false);
    }

    public function test_property_detail_contains_lodging_business_structured_data(): void
    {
        $property = Property::query()->create([
            'name' => 'Villa Structured Data',
            'slug' => 'villa-structured-data',
            'meta_description' => 'Descripción schema test',
            'price_weekly' => 1700,
            'bedrooms' => 3,
            'guests' => 6,
            'is_published' => true,
        ]);

        $response = $this->get(route('properties.show', $property->slug));

        $response->assertOk();
        $response->assertSee('"@type":"LodgingBusiness"', false);
        $response->assertSee('"name":"Villa Structured Data"', false);
        $response->assertSee('"priceCurrency":"USD"', false);
    }
}
