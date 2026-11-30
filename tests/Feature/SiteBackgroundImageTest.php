<?php

declare(strict_types=1);

use App\Filament\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('background image uploads allow up to 50 MB at both upload validation layers', function (): void {
    config()->set('haseera.admin_google_emails', 'admin@example.com');

    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));

    expect(config('livewire.temporary_file_upload.rules'))
        ->toBe(['required', 'file', 'max:512000']);

    Livewire::test(ManageSiteSettings::class)
        ->assertSchemaComponentExists(
            'background_image',
            checkComponentUsing: fn (FileUpload $component): bool => $component->getMaxSize() === 51200
                && $component->getAcceptedFileTypes() === ['image/jpeg', 'image/png', 'image/webp']
                && $component->shouldPreventFilePathTampering(),
        );
});

test('site background image can be persisted', function () {
    $settings = SiteSetting::instance();

    $settings->update([
        'background_image' => 'settings/backgrounds/site-background.webp',
    ]);

    expect($settings->fresh()->background_image)
        ->toBe('settings/backgrounds/site-background.webp');
});

test('site background image renders only inside the homepage hero', function () {
    SiteSetting::instance()->update([
        'background_image' => 'settings/backgrounds/site-background.webp',
    ]);

    $html = $this->get('/')
        ->assertSuccessful()
        ->getContent();

    expect($html)
        ->toContain('id="hero"')
        ->toContain('bg-cover bg-center bg-no-repeat')
        ->toContain("background-image: url('".Storage::disk('public')->url('settings/backgrounds/site-background.webp')."');")
        ->toContain('absolute inset-0 bg-black/50 pointer-events-none')
        ->not->toMatch('/<body[^>]+background-image:/s');
});

test('standalone pages do not use the site background image', function (string $url) {
    SiteSetting::instance()->update([
        'background_image' => 'settings/backgrounds/site-background.webp',
    ]);

    $this->get($url)
        ->assertSuccessful()
        ->assertDontSee('/storage/settings/backgrounds/site-background.webp', false)
        ->assertSee('bg-[#111111] text-white antialiased', false);
})->with(['/portfolio', '/kontak']);

test('public pages keep the fallback background without an overlay', function (string $url) {
    SiteSetting::instance()->update(['background_image' => null]);

    $this->get($url)
        ->assertSuccessful()
        ->assertSee('bg-[#111111] text-white antialiased', false)
        ->assertDontSee('absolute inset-0 bg-black/50 pointer-events-none', false);
})->with(['/', '/portfolio', '/kontak']);

test('saving settings with existing background image does not fail tampering validation', function (): void {
    config()->set('haseera.admin_google_emails', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));

    SiteSetting::instance()->update([
        'site_name' => 'Haseera',
        'background_image' => 'settings/backgrounds/01M0AB1AQR3A3J6SSMFWGAZDEQ.png',
        'seo_title' => 'Initial SEO Title',
    ]);

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'seo_title' => 'Updated SEO Title',
            'seo_description' => 'Updated SEO Description',
            'seo_keywords' => str_repeat('jasa video bumper event, animasi event, motion graphic, ', 20),
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(SiteSetting::instance()->fresh()->seo_title)->toBe('Updated SEO Title')
        ->and(strlen(SiteSetting::instance()->fresh()->seo_keywords))->toBeGreaterThan(500);
});

test('site settings form exposes hero background video upload and URL fields', function (): void {
    config()->set('haseera.admin_google_emails', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));

    Livewire::test(ManageSiteSettings::class)
        ->assertSchemaComponentExists(
            'background_video',
            checkComponentUsing: fn (FileUpload $component): bool => $component->getMaxSize() === 512000
                && $component->shouldPreventFilePathTampering(),
        )
        ->assertSchemaComponentExists(
            'background_video_mobile',
            checkComponentUsing: fn (FileUpload $component): bool => $component->getMaxSize() === 512000
                && $component->shouldPreventFilePathTampering(),
        )
        ->assertSchemaComponentExists('background_youtube_url')
        ->assertSchemaComponentExists('background_gdrive_url');
});

test('hero background video priority renders youtube over gdrive, local video, and image', function (): void {
    Storage::fake('public');

    SiteSetting::instance()->update([
        'background_image' => 'settings/backgrounds/poster.webp',
        'background_video' => 'settings/backgrounds/videos/hero.mp4',
        'background_gdrive_url' => 'https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQRstuVWxyz/view',
        'background_youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&amp;mute=1&amp;controls=0&amp;loop=1&amp;playlist=dQw4w9WgXcQ&amp;playsinline=1', false)
        ->assertSee('absolute inset-0 bg-black/50 pointer-events-none', false)
        ->assertDontSee('https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQRstuVWxyz/preview', false)
        ->assertDontSee('<video autoplay muted loop playsinline', false);
});

test('hero background gdrive video renders when youtube is empty', function (): void {
    Storage::fake('public');

    SiteSetting::instance()->update([
        'background_image' => 'settings/backgrounds/poster.webp',
        'background_video' => 'settings/backgrounds/videos/hero.mp4',
        'background_gdrive_url' => 'https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQRstuVWxyz/view',
        'background_youtube_url' => null,
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('<iframe src="https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQRstuVWxyz/preview"', false)
        ->assertSee('absolute inset-0 bg-black/50 pointer-events-none', false)
        ->assertDontSee('<video autoplay muted loop playsinline', false);
});

test('hero background local video renders with poster fallback when url embeds are absent', function (): void {
    Storage::fake('public');

    SiteSetting::instance()->update([
        'background_image' => 'settings/backgrounds/poster.webp',
        'background_video' => 'settings/backgrounds/videos/hero.webm',
        'background_gdrive_url' => null,
        'background_youtube_url' => null,
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('<video autoplay muted loop playsinline', false)
        ->assertSee('preload="auto"', false)
        ->assertSee('aria-hidden="true"', false)
        ->assertSee('data-hero-video', false)
        ->assertSee('data-desktop-src="'.Storage::disk('public')->url('settings/backgrounds/videos/hero.webm').'"', false)
        ->assertSee('<source src="'.Storage::disk('public')->url('settings/backgrounds/videos/hero.webm').'"', false)
        ->assertDontSee('data-src=', false)
        ->assertSee('type="video/webm"', false)
        ->assertSee('poster="'.Storage::disk('public')->url('settings/backgrounds/poster.webp').'"', false)
        ->assertSee('<img src="'.Storage::disk('public')->url('settings/backgrounds/poster.webp').'"', false)
        ->assertSee('<link rel="preload" as="image" href="'.Storage::disk('public')->url('settings/backgrounds/poster.webp').'" fetchpriority="high">', false)
        ->assertSee('absolute inset-0 bg-black/50 pointer-events-none', false);
});

test('hero background mobile video renders responsive source and cleans up replaced file', function (): void {
    config()->set('haseera.admin_google_emails', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));

    Storage::fake('public');
    Storage::disk('public')->put('settings/backgrounds/videos/mobile/old-mobile.mp4', 'old-mobile');
    Storage::disk('public')->put('settings/backgrounds/videos/mobile/new-mobile.mp4', 'new-mobile');

    SiteSetting::instance()->update([
        'site_name' => 'Haseera',
        'background_video' => 'settings/backgrounds/videos/hero.mp4',
        'background_video_mobile' => 'settings/backgrounds/videos/mobile/old-mobile.mp4',
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('data-desktop-src="'.Storage::disk('public')->url('settings/backgrounds/videos/hero.mp4').'"', false)
        ->assertSee('data-mobile-src="'.Storage::disk('public')->url('settings/backgrounds/videos/mobile/old-mobile.mp4').'"', false)
        ->assertDontSee('<source media=', false)
        ->assertSee('min-h-[85dvh]', false);

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'background_video_mobile' => ['settings/backgrounds/videos/mobile/new-mobile.mp4'],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    Storage::disk('public')->assertMissing('settings/backgrounds/videos/mobile/old-mobile.mp4');
    Storage::disk('public')->assertExists('settings/backgrounds/videos/mobile/new-mobile.mp4');
    expect(SiteSetting::instance()->fresh()->background_video_mobile)->toBe('settings/backgrounds/videos/mobile/new-mobile.mp4');
});

test('standalone pages do not render hero background video', function (string $url): void {
    Storage::fake('public');

    SiteSetting::instance()->update([
        'background_video' => 'settings/backgrounds/videos/hero.mp4',
        'background_youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
        'background_gdrive_url' => 'https://drive.google.com/file/d/1AbCdEfGhIjKlMnOpQRstuVWxyz/view',
    ]);

    $this->get($url)
        ->assertSuccessful()
        ->assertDontSee('settings/backgrounds/videos/hero.mp4', false)
        ->assertDontSee('dQw4w9WgXcQ', false)
        ->assertDontSee('1AbCdEfGhIjKlMnOpQRstuVWxyz', false);
})->with(['/portfolio', '/kontak']);

test('replacing hero background video deletes the previous uploaded video file', function (): void {
    config()->set('haseera.admin_google_emails', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));

    Storage::fake('public');
    Storage::disk('public')->put('settings/backgrounds/videos/old-hero.mp4', 'old-video');
    Storage::disk('public')->put('settings/backgrounds/videos/new-hero.mp4', 'new-video');

    SiteSetting::instance()->update([
        'site_name' => 'Haseera',
        'background_video' => 'settings/backgrounds/videos/old-hero.mp4',
    ]);

    Livewire::test(ManageSiteSettings::class)
        ->fillForm([
            'background_video' => ['settings/backgrounds/videos/new-hero.mp4'],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    Storage::disk('public')->assertMissing('settings/backgrounds/videos/old-hero.mp4');
    Storage::disk('public')->assertExists('settings/backgrounds/videos/new-hero.mp4');
    expect(SiteSetting::instance()->fresh()->background_video)->toBe('settings/backgrounds/videos/new-hero.mp4');
});

test('hero section omits overlay heading and description while preserving both CTAs', function (): void {
    Storage::fake('public');

    SiteSetting::instance()->update([
        'background_video' => 'settings/backgrounds/videos/hero.mp4',
        'hero_badge' => 'Creative Digital Agency',
        'hero_title' => "Motion\nDigital & Visual Production\nCreative Design",
        'hero_description' => 'Kami menghadirkan pengalaman visual yang memukau dan solusi digital yang mendorong pertumbuhan bisnis Anda ke level berikutnya.',
        'hero_primary_button_text' => 'Mulai Proyek',
        'hero_primary_button_url' => '#contact',
        'hero_secondary_button_text' => 'Lihat Portofolio',
        'hero_secondary_button_url' => '#portfolio',
    ]);

    $this->get('/')
        ->assertSuccessful()
        ->assertDontSee('Creative Digital Agency', false)
        ->assertDontSee('Digital &amp; Visual Production', false)
        ->assertDontSee('Kami menghadirkan pengalaman visual yang memukau', false)
        ->assertSee('Mulai Proyek', false)
        ->assertSee('href="#contact"', false)
        ->assertSee('Lihat Portofolio', false)
        ->assertSee('href="#portfolio"', false)
        ->assertSee('aspect-video', false)
        ->assertSee('lg:mt-auto', false);
});
