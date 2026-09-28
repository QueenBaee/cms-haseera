<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AboutBenefit;
use App\Models\CompanyStatistic;
use App\Models\LandingPageSetting;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class UpdateClientContentSeeder extends Seeder
{
    public function run(): void
    {
        $siteSetting = SiteSetting::instance();
        $logoPath = $siteSetting->logo ?: 'site/01M04K2QAGVESMWS21KG6ED2H6.jpg';

        $aboutDescription = 'Haseera Digital Creative adalah visual creative studio yang menerjemahkan ide menjadi pengalaman visual untuk berbagai kebutuhan event. Kami mengembangkan motion, animation, 3D, dan video dengan pendekatan yang berangkat dari konsep, karakter, dan kebutuhan setiap acara. Karena bagi kami, visual bukan sekadar apa yang terlihat di layar. Visual adalah bagian dari cerita, atmosfer, dan pengalaman yang tidak terlupakan.';

        $companyDescription = 'Haseera Digital Creative adalah visual creative studio yang menghadirkan solusi visual digital yang imersif. menerjemahkan ide menjadi pengalaman visual untuk berbagai kebutuhan event.';

        $siteSetting->update([
            'favicon' => $logoPath,
            'about_description' => $aboutDescription,
            'company_description' => $companyDescription,
        ]);

        if ($landingSetting = LandingPageSetting::query()->first()) {
            $landingSetting->update([
                'favicon' => $logoPath,
                'company_description' => $companyDescription,
            ]);
        }

        $benefitTitles = [
            'Kreativitas tanpa batas',
            'Konsultasi Secara Gratis',
            'Tim Profesional yang Berpengalaman',
            'Amanah dan Tepat Waktu',
        ];

        AboutBenefit::query()->delete();
        foreach ($benefitTitles as $index => $title) {
            AboutBenefit::create([
                'title' => $title,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        $statistics = [
            ['value' => '50+', 'label' => 'Project Completed', 'sort_order' => 1],
            ['value' => '20+', 'label' => 'Brand & Institution', 'sort_order' => 2],
            ['value' => '100+', 'label' => 'Visual Produced', 'sort_order' => 3],
            ['value' => '3+ Years', 'label' => 'Creative Experience', 'sort_order' => 4],
        ];

        $activeIds = [];
        foreach ($statistics as $stat) {
            $record = CompanyStatistic::withTrashed()->updateOrCreate(
                ['sort_order' => $stat['sort_order']],
                array_merge($stat, [
                    'prefix' => null,
                    'suffix' => null,
                    'description' => null,
                    'is_active' => true,
                    'deleted_at' => null,
                ])
            );
            $activeIds[] = $record->id;
        }

        CompanyStatistic::query()
            ->whereNotIn('id', $activeIds)
            ->delete();

        Cache::flush();
    }
}
