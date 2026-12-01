<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageFoundationTest extends TestCase
{
    public function test_homepage_renders_all_corporate_sections_seo_and_landmarks(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('TAQDEES Technical Services L.L.C S.O.C.', false);
        $response->assertSee('<main id="main-content"', false);
        $response->assertSee('<footer id="contact"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('Skip to main content');

        // Verify all 9 homepage sections and demonstration markers
        $response->assertSee('id="hero"', false);
        $response->assertSee('id="introduction"', false);
        $response->assertSee('id="services"', false);
        $response->assertSee('id="philosophy"', false);
        $response->assertSee('id="projects"', false);
        $response->assertSee('id="capabilities"', false);
        $response->assertSee('id="inquiry"', false);
        $response->assertSee('DEMO — 01', false);
        $response->assertSee('MEP Engineering &amp; Building Systems', false);
        $response->assertSee('images/editorial/hero-architecture.webp', false);
    }

    public function test_brand_logo_renders_local_asset_with_preserved_aspect_ratio_when_present(): void
    {
        $logoRelativePath = config('site.logos.dark');
        $logoAbsolutePath = public_path($logoRelativePath);
        $createdTempLogo = false;

        if (! file_exists($logoAbsolutePath)) {
            $directory = dirname($logoAbsolutePath);
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            file_put_contents(
                $logoAbsolutePath,
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=')
            );
            $createdTempLogo = true;
        }

        try {
            $response = $this->get(route('home'));

            $response->assertOk();
            $response->assertSee(asset($logoRelativePath), false);
            $response->assertSee('object-contain', false);
            $response->assertSee('w-auto', false);
        } finally {
            if ($createdTempLogo && file_exists($logoAbsolutePath)) {
                unlink($logoAbsolutePath);
            }
        }
    }
}
