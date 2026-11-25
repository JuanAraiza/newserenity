<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoLegacyRedirectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_redirects_legacy_index_php_to_home_with_301(): void
    {
        $this->get('/index.php')
            ->assertRedirect(url('/'))
            ->assertStatus(301);
    }

    public function test_it_redirects_legacy_qs_rentals_to_new_listing_url(): void
    {
        $this->get('/?QS=rentals')
            ->assertRedirect(route('properties.index'))
            ->assertStatus(301);
    }

    public function test_it_redirects_legacy_qs_rental_detail_slug_to_new_detail_url(): void
    {
        $property = Property::query()->create([
            'name' => 'Villa Legacy Redirect',
            'slug' => 'villa-legacy-redirect',
            'is_published' => true,
        ]);

        $this->get('/?QS=rentals/'.$property->slug)
            ->assertRedirect(route('properties.show', $property->slug))
            ->assertStatus(301);
    }

    public function test_it_redirects_legacy_sitemap_qs_to_new_sitemap_url(): void
    {
        $this->get('/?QS=propiedades_sitemap.xml')
            ->assertRedirect(route('sitemap'))
            ->assertStatus(301);
    }
}
