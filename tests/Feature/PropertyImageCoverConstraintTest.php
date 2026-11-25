<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PropertyImageCoverConstraintTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_prevents_two_cover_images_for_the_same_property(): void
    {
        $propertyId = DB::table('properties')->insertGetId([
            'name' => 'Casa Test',
            'slug' => 'casa-test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('property_images')->insert([
            'property_id' => $propertyId,
            'path' => 'properties/casa-test-1.jpg',
            'sort_order' => 1,
            'is_cover' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->expectException(QueryException::class);

        DB::table('property_images')->insert([
            'property_id' => $propertyId,
            'path' => 'properties/casa-test-2.jpg',
            'sort_order' => 2,
            'is_cover' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_it_allows_multiple_non_cover_images_for_the_same_property(): void
    {
        $propertyId = DB::table('properties')->insertGetId([
            'name' => 'Casa Test 2',
            'slug' => 'casa-test-2',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('property_images')->insert([
            [
                'property_id' => $propertyId,
                'path' => 'properties/casa-test-2-1.jpg',
                'sort_order' => 1,
                'is_cover' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'property_id' => $propertyId,
                'path' => 'properties/casa-test-2-2.jpg',
                'sort_order' => 2,
                'is_cover' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $count = DB::table('property_images')
            ->where('property_id', $propertyId)
            ->count();

        $this->assertSame(2, $count);
    }
}
