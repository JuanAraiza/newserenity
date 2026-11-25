<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => now()->toDateString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => route('properties.index'),
                'lastmod' => now()->toDateString(),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
        ];

        $properties = Property::query()
            ->published()
            ->get(['slug', 'updated_at']);

        foreach ($properties as $property) {
            $urls[] = [
                'loc' => route('properties.show', $property->slug),
                'lastmod' => $property->updated_at?->toDateString() ?? now()->toDateString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $xmlItems = collect($urls)
            ->map(function (array $url): string {
                $loc = htmlspecialchars($url['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $lastmod = htmlspecialchars($url['lastmod'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $changefreq = htmlspecialchars($url['changefreq'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $priority = htmlspecialchars($url['priority'], ENT_XML1 | ENT_COMPAT, 'UTF-8');

                return "<url><loc>{$loc}</loc><lastmod>{$lastmod}</lastmod><changefreq>{$changefreq}</changefreq><priority>{$priority}</priority></url>";
            })
            ->implode('');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            .$xmlItems
            .'</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /administrador',
            'Sitemap: '.route('sitemap'),
            '',
        ]);

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
