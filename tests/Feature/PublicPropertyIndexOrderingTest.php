<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPropertyIndexOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_featured_properties_are_listed_before_non_featured_properties(): void
    {
        Property::query()->create([
            'name' => 'Propiedad normal',
            'slug' => 'propiedad-normal',
            'is_published' => true,
            'is_featured' => false,
        ]);

        Property::query()->create([
            'name' => 'Propiedad destacada',
            'slug' => 'propiedad-destacada',
            'is_published' => true,
            'is_featured' => true,
        ]);

        $response = $this->get(route('properties.index'));

        $response->assertOk();
        $response->assertSeeTextInOrder([
            'Propiedad destacada',
            'Propiedad normal',
        ]);
    }
}
