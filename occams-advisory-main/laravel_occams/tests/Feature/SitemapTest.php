<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitemapTest extends TestCase
{
    public function test_sitemap_xml_route_returns_xml_response(): void
    {
        config()->set('app.url', 'https://www.occamsadvisory.com');

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
        $response->assertSee('https://www.occamsadvisory.com/', false);
        $response->assertSee('https://www.occamsadvisory.com/about', false);
        $response->assertSee('https://www.occamsadvisory.com/digital-marketing-agency/', false);
    }
}
