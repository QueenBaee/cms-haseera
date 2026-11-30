@php
    $heroYoutubeEmbed = $settings?->background_youtube_embed_url;
    $heroGdriveEmbed = $settings?->background_gdrive_embed_url;
    $heroVideoFile = filled($settings?->background_video) ? $settings->background_video : null;
    $heroBackgroundImage = filled($settings?->background_image) ? $settings->background_image : null;
    $hasHeroVideo = filled($heroYoutubeEmbed) || filled($heroGdriveEmbed) || filled($heroVideoFile);
    $hasHeroBackgroundMedia = $hasHeroVideo || filled($heroBackgroundImage);
    $heroPosterUrl = $heroBackgroundImage
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($heroBackgroundImage)
        : null;
@endphp

<section id="hero"
         aria-label="{{ $settings?->site_name ?? 'Hero' }}"
         class="relative flex flex-col overflow-clip pt-16 bg-[#111111] bg-cover bg-center bg-no-repeat {{ $hasHeroVideo ? 'lg:pt-0 lg:min-h-screen lg:min-h-dvh' : 'justify-end min-h-[65svh] sm:min-h-[75svh] lg:min-h-screen lg:min-h-dvh' }}"
         @if($heroPosterUrl)
         style="background-image: url('{{ $heroPosterUrl }}');"
         @endif>

    @if($heroYoutubeEmbed)
    <div class="relative z-10 w-full aspect-video overflow-clip lg:absolute lg:inset-0 lg:z-0 lg:aspect-auto lg:h-full pointer-events-none" aria-hidden="true">
        <iframe src="{{ $heroYoutubeEmbed }}"
                title="Background Video {{ $settings?->site_name ?? 'Hero' }}"
                class="block absolute inset-0 w-full h-full lg:top-1/2 lg:left-1/2 lg:inset-auto lg:-translate-x-1/2 lg:-translate-y-1/2 lg:w-[max(100%,177.78dvh)] lg:h-[max(100%,56.25dvw)] border-0 pointer-events-none"
                allow="autoplay; encrypted-media; picture-in-picture"
                allowfullscreen></iframe>
        <div class="lg:hidden absolute inset-x-0 bottom-0 h-14 sm:h-20 bg-gradient-to-t from-[#111111] via-[#111111]/55 to-transparent pointer-events-none"></div>
    </div>
    @elseif($heroGdriveEmbed)
    <div class="relative z-10 w-full aspect-video overflow-clip lg:absolute lg:inset-0 lg:z-0 lg:aspect-auto lg:h-full pointer-events-none" aria-hidden="true">
        <iframe src="{{ $heroGdriveEmbed }}"
                title="Background Video {{ $settings?->site_name ?? 'Hero' }}"
                class="block absolute inset-0 w-full h-full lg:top-1/2 lg:left-1/2 lg:inset-auto lg:-translate-x-1/2 lg:-translate-y-1/2 lg:w-[max(100%,177.78dvh)] lg:h-[max(100%,56.25dvw)] border-0 pointer-events-none"
                allow="autoplay; fullscreen"
                allowfullscreen></iframe>
        <div class="lg:hidden absolute inset-x-0 bottom-0 h-14 sm:h-20 bg-gradient-to-t from-[#111111] via-[#111111]/55 to-transparent pointer-events-none"></div>
    </div>
    @elseif($heroVideoFile)
    <div class="relative z-10 w-full aspect-video overflow-clip lg:absolute lg:inset-0 lg:z-0 lg:aspect-auto lg:h-full pointer-events-none" aria-hidden="true">
        <video autoplay muted loop playsinline
               class="block w-full h-full object-contain lg:object-cover lg:object-center"
               @if($heroPosterUrl) poster="{{ $heroPosterUrl }}" @endif>
            <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($heroVideoFile) }}"
                    type="{{ match (strtolower(pathinfo($heroVideoFile, PATHINFO_EXTENSION))) {
                        'webm' => 'video/webm',
                        'mov' => 'video/quicktime',
                        default => 'video/mp4',
                    } }}">
        </video>
        <div class="lg:hidden absolute inset-x-0 bottom-0 h-14 sm:h-20 bg-gradient-to-t from-[#111111] via-[#111111]/55 to-transparent pointer-events-none"></div>
    </div>
    @endif

    @if($hasHeroBackgroundMedia)
    <div class="absolute inset-0 bg-black/50 pointer-events-none z-[1]" aria-hidden="true"></div>
    @endif

    @if($hasHeroVideo)
    <div class="hidden lg:block absolute inset-x-0 bottom-0 z-[2] h-44 bg-gradient-to-t from-[#111111]/90 via-[#111111]/45 to-transparent pointer-events-none" aria-hidden="true"></div>
    @endif

    {{-- Purple radial glow background --}}
    <div class="absolute inset-0 z-[1] pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] rounded-full opacity-20"
             style="background: radial-gradient(ellipse at center, #7C3AED 0%, #4C1D95 40%, transparent 70%);">
        </div>
        <div class="lg:hidden absolute bottom-0 left-1/2 -translate-x-1/2 w-[560px] h-[320px] rounded-full opacity-25"
             style="background: radial-gradient(ellipse at center, #7C3AED 0%, #4C1D95 45%, transparent 75%);">
        </div>
        <div class="absolute top-0 right-0 w-96 h-96 rounded-full opacity-10"
             style="background: radial-gradient(ellipse at center, #8B5CF6 0%, transparent 70%);">
        </div>
    </div>

    {{-- Grid pattern overlay --}}
    <div class="absolute inset-0 z-[1] opacity-[0.03] pointer-events-none" aria-hidden="true"
         style="background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 pt-2 pb-8 sm:pt-3 sm:pb-10 lg:mt-auto lg:pt-0 lg:pb-10 xl:pb-12 text-center">

        {{-- CTA Buttons --}}
        <div class="flex w-full flex-col sm:flex-row items-center justify-center gap-4">
            @if($settings->hero_primary_button_text)
            <a href="{{ $settings->hero_primary_button_url ?? '#' }}"
               class="group inline-flex w-full max-w-xs sm:w-auto sm:max-w-full items-center justify-center gap-2 px-6 sm:px-8 py-3.5 rounded-xl text-[#111111] text-center font-semibold text-base hover:brightness-105 transition-all duration-200 hover:scale-105 shadow-lg shadow-black/25"
               style="background-color: var(--btn-primary);">
                {{ $settings->hero_primary_button_text }}
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
            @endif

            @if($settings->hero_secondary_button_text)
            <a href="{{ $settings->hero_secondary_button_url ?? '#' }}"
               class="inline-flex w-full max-w-xs sm:w-auto sm:max-w-full items-center justify-center gap-2 px-6 sm:px-8 py-3.5 rounded-xl border border-white/15 bg-[#111111]/55 backdrop-blur-sm text-white text-center font-semibold text-base hover:bg-white/10 hover:border-white/25 transition-all duration-200">
                {{ $settings->hero_secondary_button_text }}
            </a>
            @endif
        </div>

        {{-- Scroll indicator --}}
        <div class="mt-6 sm:mt-8 flex justify-center animate-bounce" aria-hidden="true">
            <svg class="w-5 h-5 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>
