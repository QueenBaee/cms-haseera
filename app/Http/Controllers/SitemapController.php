<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Handle the incoming request to generate sitemap.xml.
     */
    public function __invoke(): Response
    {
        $services = Service::query()
            ->where('is_active', true)
            ->whereNotNull('slug')
            ->select(['slug', 'updated_at'])
            ->get();

        $portfolios = Portfolio::query()
            ->where('is_active', true)
            ->whereNotNull('slug')
            ->select(['slug', 'updated_at'])
            ->get();

        return response()
            ->view('sitemap', compact('services', 'portfolios'))
            ->header('Content-Type', 'text/xml');
    }
}
