<?php

declare(strict_types=1);

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\Service;

test('sitemap.xml returns valid xml response with 200 status code', function (): void {
    $category = PortfolioCategory::create(['name' => 'Motion', 'slug' => 'motion', 'sort_order' => 1]);

    Service::create([
        'title' => 'Motion Design',
        'slug' => 'motion-design',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    Portfolio::create([
        'title' => 'Project Video',
        'slug' => 'project-video',
        'portfolio_category_id' => $category->id,
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $response = $this->get('/sitemap.xml');

    $response->assertSuccessful()
        ->assertHeader('Content-Type', 'text/xml; charset=UTF-8')
        ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
        ->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false)
        ->assertSee('<loc>'.url('/').'</loc>', false)
        ->assertSee('<loc>'.url('/portfolio').'</loc>', false)
        ->assertSee('<loc>'.url('/kontak').'</loc>', false)
        ->assertSee('<loc>'.url('/services/motion-design').'</loc>', false)
        ->assertSee('<loc>'.url('/portfolio/project-video').'</loc>', false);
});

test('inactive services are excluded from sitemap.xml', function (): void {
    Service::query()->forceDelete();

    Service::create([
        'title' => 'Inactive Service',
        'slug' => 'inactive-service',
        'is_active' => false,
        'sort_order' => 1,
    ]);

    $this->get('/sitemap.xml')
        ->assertSuccessful()
        ->assertDontSee(url('/services/inactive-service'), false);
});
