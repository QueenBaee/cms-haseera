<?php

declare(strict_types=1);

use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\SiteSetting;

test('SiteSetting getOgImageUrl returns og_image when present', function (): void {
    $setting = SiteSetting::instance();
    $setting->update([
        'og_image' => 'site/my-og.jpg',
        'background_image' => 'site/bg.jpg',
        'logo' => 'site/logo.png',
    ]);

    expect($setting->getOgImageUrl())->toBe(asset('storage/site/my-og.jpg'));
});

test('SiteSetting getOgImageUrl falls back to logo when og_image is null', function (): void {
    $setting = SiteSetting::instance();
    $setting->update([
        'og_image' => null,
        'background_image' => 'site/bg.jpg',
        'logo' => 'site/logo.png',
    ]);

    expect($setting->getOgImageUrl())->toBe(asset('storage/site/logo.png'));
});

test('SiteSetting getOgImageUrl falls back to background_image on homepage when og_image and logo are null', function (): void {
    $setting = SiteSetting::instance();
    $setting->update([
        'og_image' => null,
        'background_image' => 'site/bg.jpg',
        'logo_dark' => null,
        'logo' => null,
    ]);

    expect($setting->getOgImageUrl(true))->toBe(asset('storage/site/bg.jpg'));
    expect($setting->getOgImageUrl(false))->toBeNull();
});

test('SiteSetting getOgImageUrl falls back to random portfolio cover when settings images are null', function (): void {
    $setting = SiteSetting::instance();
    $setting->update([
        'og_image' => null,
        'background_image' => null,
        'logo_dark' => null,
        'logo' => null,
    ]);

    $category = PortfolioCategory::create(['name' => 'Design', 'slug' => 'design', 'sort_order' => 1]);
    Portfolio::create([
        'title' => 'Project A',
        'slug' => 'project-a',
        'portfolio_category_id' => $category->id,
        'cover_image' => 'portfolios/cover-a.jpg',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    expect($setting->getOgImageUrl())->toBe(asset('storage/portfolios/cover-a.jpg'));
});

test('home page renders og:image meta tag using fallback', function (): void {
    $setting = SiteSetting::instance();
    $setting->update([
        'og_image' => null,
        'background_image' => 'site/bg.jpg',
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('<meta property="og:image" content="'.asset('storage/site/bg.jpg').'"', false)
        ->assertSee('<meta name="twitter:image" content="'.asset('storage/site/bg.jpg').'"', false);
});

test('portfolio and contact pages render og:image meta tag using fallback', function (): void {
    $setting = SiteSetting::instance();
    $setting->update([
        'og_image' => 'site/og-test.png',
    ]);

    $this->get(route('portfolio.index'))
        ->assertSuccessful()
        ->assertSee('<meta property="og:image" content="'.asset('storage/site/og-test.png').'"', false);

    $this->get(route('contact.index'))
        ->assertSuccessful()
        ->assertSee('<meta property="og:image" content="'.asset('storage/site/og-test.png').'"', false);
});
