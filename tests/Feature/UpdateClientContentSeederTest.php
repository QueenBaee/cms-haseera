<?php

declare(strict_types=1);

use App\Models\AboutBenefit;
use App\Models\CompanyStatistic;
use App\Models\SiteSetting;
use Database\Seeders\UpdateClientContentSeeder;

test('UpdateClientContentSeeder updates site settings, benefits, and statistics correctly and is idempotent', function () {
    $this->seed(UpdateClientContentSeeder::class);
    $this->seed(UpdateClientContentSeeder::class);

    $settings = SiteSetting::first();
    expect($settings->favicon)->not()->toBeNull()
        ->and($settings->about_description)->toContain('Haseera Digital Creative adalah visual creative studio')
        ->and($settings->company_description)->toContain('Haseera Digital Creative adalah visual creative studio yang menghadirkan solusi visual digital yang imersif');

    $benefits = AboutBenefit::active()->ordered()->pluck('title')->all();
    expect($benefits)->toBe([
        'Kreativitas tanpa batas',
        'Konsultasi Secara Gratis',
        'Tim Profesional yang Berpengalaman',
        'Amanah dan Tepat Waktu',
    ]);

    $stats = CompanyStatistic::active()->ordered()->get(['value', 'label'])->toArray();
    expect($stats)->toBe([
        ['value' => '50+', 'label' => 'Project Completed'],
        ['value' => '20+', 'label' => 'Brand & Institution'],
        ['value' => '100+', 'label' => 'Visual Produced'],
        ['value' => '3+ Years', 'label' => 'Creative Experience'],
    ]);
});
