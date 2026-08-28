{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    {{-- Homepage --}}
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>

    {{-- Portfolio Page --}}
    <url>
        <loc>{{ url('/portfolio') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>

    {{-- Contact Page --}}
    <url>
        <loc>{{ url('/kontak') }}</loc>
        <lastmod>{{ now()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    {{-- Services --}}
    @foreach ($services as $service)
        @if (! empty($service->slug))
        <url>
            <loc>{{ url('/services/' . $service->slug) }}</loc>
            <lastmod>{{ ($service->updated_at ?? now())->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.8</priority>
        </url>
        @endif
    @endforeach

    {{-- Portfolios --}}
    @foreach ($portfolios as $portfolio)
        @if (! empty($portfolio->slug))
        <url>
            <loc>{{ url('/portfolio/' . $portfolio->slug) }}</loc>
            <lastmod>{{ ($portfolio->updated_at ?? now())->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.8</priority>
        </url>
        @endif
    @endforeach
</urlset>
