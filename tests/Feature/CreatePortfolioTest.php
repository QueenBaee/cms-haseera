<?php

declare(strict_types=1);

use App\Filament\Resources\Portfolios\Pages\CreatePortfolio;
use App\Models\Portfolio;
use App\Models\PortfolioCategory;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function (): void {
    config()->set('haseera.admin_google_emails', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));
});

test('authenticated admin can render portfolio create page', function (): void {
    $this->get('/admin/portfolios/create')
        ->assertSuccessful();
});

test('admin can create a new portfolio successfully', function (): void {
    $category = PortfolioCategory::create(['name' => 'Motion Design', 'slug' => 'motion-design', 'sort_order' => 1]);

    Livewire::test(CreatePortfolio::class)
        ->fillForm([
            'title' => 'Project Video Bumper 2026',
            'portfolio_category_id' => $category->id,
            'client_name' => 'PT Client Demo',
            'youtube_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'short_description' => 'Animasi video bumper untuk event tahunan.',
            'layout_variant' => 'image_left',
            'image_fit' => 'cover',
            'content_alignment' => 'left',
            'sort_order' => 1,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Portfolio::where('title', 'Project Video Bumper 2026')->exists())->toBeTrue()
        ->and(Portfolio::where('title', 'Project Video Bumper 2026')->first()->slug)->toBe('project-video-bumper-2026');
});

