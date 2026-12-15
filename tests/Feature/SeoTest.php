<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoTest extends TestCase
{
    public function test_unknown_url_renders_branded_404(): void
    {
        $response = $this->get('/definitely-not-a-real-page');

        $response->assertNotFound();
        $response->assertSee('error-title', false);
        $response->assertSee("This page doesn't exist.", false);
        // Search engines must not index error pages
        $response->assertSee('name="robots" content="noindex"', false);
    }

    public function test_sitemap_serves_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('http://www.sitemaps.org/schemas/sitemap/0.9', false);
        $response->assertSee('<urlset', false);
        $response->assertSee('</urlset>', false);
        // Homepage and projects are always advertised
        $response->assertSee('<loc>' . url('/projects') . '</loc>', false);
    }

    public function test_sitemap_is_linked_from_robots(): void
    {
        $robots = file_get_contents(base_path('public/robots.txt'));

        $this->assertStringContainsString('Sitemap:', $robots);
    }

    public function test_homepage_and_projects_carry_canonical_urls(): void
    {
        $this->get('/')->assertOk()->assertSee('rel="canonical"', false);
        $this->get('/projects')->assertOk()->assertSee('rel="canonical"', false);
    }
}