<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_xml_endpoint_returns_dynamic_urls(): void
    {
        $property = Property::query()->create([
            'name' => 'Villa SEO',
            'slug' => 'villa-seo',
            'is_published' => true,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
        $response->assertSee(route('home'), false);
        $response->assertSee(route('properties.index'), false);
        $response->assertSee(route('properties.show', $property->slug), false);
    }

    public function test_robots_txt_endpoint_includes_sitemap_reference(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('User-agent: *', false);
        $response->assertSee('Disallow: /administrador', false);
        $response->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_property_detail_renders_open_graph_metadata(): void
    {
        $property = Property::query()->create([
            'name' => 'Villa Meta',
            'slug' => 'villa-meta',
            'meta_title' => 'Villa Meta Title',
            'meta_description' => 'Descripción SEO para villa meta.',
            'is_published' => true,
        ]);

        $response = $this->get(route('properties.show', $property->slug));

        $response->assertOk();
        $response->assertSee('<meta property="og:title" content="Villa Meta Title">', false);
        $response->assertSee('<meta property="og:description" content="Descripción SEO para villa meta.">', false);
        $response->assertSee('<link rel="canonical" href="'.route('properties.show', $property->slug).'">', false);
    }
}
