@php
    $heroYoutubeEmbed = $settings?->background_youtube_embed_url;
    $heroGdriveEmbed = $settings?->background_gdrive_embed_url;
    $heroVideoFile = filled($settings?->background_video) ? $settings->background_video : null;
    $heroMobileVideoFile = filled($settings?->background_video_mobile) ? $settings->background_video_mobile : null;
    $heroPrimaryVideoFile = $heroVideoFile ?? $heroMobileVideoFile;
    $hasDedicatedMobileVideo = filled($heroMobileVideoFile);
    $heroBackgroundImage = filled($settings?->background_image) ? $settings->background_image : null;
    $hasHeroVideo = filled($heroYoutubeEmbed) || filled($heroGdriveEmbed) || filled($heroPrimaryVideoFile);
    $hasHeroBackgroundMedia = $hasHeroVideo || filled($heroBackgroundImage);
    $heroPosterUrl = $heroBackgroundImage
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($heroBackgroundImage)
        : null;
    $resolveVideoMime = static fn (string $path): string => match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
        'webm' => 'video/webm',
        'mov' => 'video/quicktime',
        default => 'video/mp4',
    };
    $heroPrimaryVideoUrl = $heroPrimaryVideoFile
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($heroPrimaryVideoFile)
        : null;
    $heroMobileVideoUrl = $heroMobileVideoFile
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($heroMobileVideoFile)
        : null;
@endphp

<section id="hero"
         aria-label="{{ $settings?->site_name ?? 'Hero' }}"
         class="relative flex flex-col overflow-clip pt-16 bg-gradient-to-b from-[#111111] via-[#111111] to-[#08000d] bg-cover bg-center bg-no-repeat {{ $hasHeroVideo ? ($hasDedicatedMobileVideo && ! $heroYoutubeEmbed && ! $heroGdriveEmbed ? 'min-h-[85svh] min-h-[85dvh] pt-0 md:min-h-0 md:pt-16 lg:pt-0 lg:min-h-screen lg:min-h-dvh' : 'lg:pt-0 lg:min-h-screen lg:min-h-dvh') : 'justify-end min-h-[65svh] sm:min-h-[75svh] lg:min-h-screen lg:min-h-dvh' }}"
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
        <div class="lg:hidden absolute inset-x-0 bottom-0 h-16 sm:h-24 bg-gradient-to-t from-[#0d0517] via-[#0d0517]/60 to-transparent pointer-events-none"></div>
    </div>
    @elseif($heroGdriveEmbed)
    <div class="relative z-10 w-full aspect-video overflow-clip lg:absolute lg:inset-0 lg:z-0 lg:aspect-auto lg:h-full pointer-events-none" aria-hidden="true">
        <iframe src="{{ $heroGdriveEmbed }}"
                title="Background Video {{ $settings?->site_name ?? 'Hero' }}"
                class="block absolute inset-0 w-full h-full lg:top-1/2 lg:left-1/2 lg:inset-auto lg:-translate-x-1/2 lg:-translate-y-1/2 lg:w-[max(100%,177.78dvh)] lg:h-[max(100%,56.25dvw)] border-0 pointer-events-none"
                allow="autoplay; fullscreen"
                allowfullscreen></iframe>
        <div class="lg:hidden absolute inset-x-0 bottom-0 h-16 sm:h-24 bg-gradient-to-t from-[#0d0517] via-[#0d0517]/60 to-transparent pointer-events-none"></div>
    </div>
    @elseif($heroPrimaryVideoFile)
    <div class="{{ $hasDedicatedMobileVideo ? 'absolute inset-0 z-0 h-full md:relative md:z-10 md:w-full md:aspect-video md:h-auto lg:absolute lg:inset-0 lg:z-0 lg:aspect-auto lg:h-full' : 'relative z-10 w-full aspect-video lg:absolute lg:inset-0 lg:z-0 lg:aspect-auto lg:h-full' }} overflow-clip pointer-events-none" aria-hidden="true">
        @if($heroPosterUrl)
        <img src="{{ $heroPosterUrl }}"
             alt=""
             aria-hidden="true"
             decoding="async"
             fetchpriority="high"
             class="absolute inset-0 z-0 block w-full h-full pointer-events-none {{ $hasDedicatedMobileVideo ? 'object-cover object-center md:object-contain lg:object-cover lg:object-center' : 'object-contain lg:object-cover lg:object-center' }}">
        @endif
        <video autoplay muted loop playsinline
               preload="auto"
               width="1920"
               height="1080"
               disablepictureinpicture
               disableremoteplayback
               aria-hidden="true"
               data-hero-video
               data-desktop-src="{{ $heroPrimaryVideoUrl }}"
               data-desktop-type="{{ $resolveVideoMime($heroPrimaryVideoFile) }}"
               @if($heroMobileVideoUrl)
               data-mobile-src="{{ $heroMobileVideoUrl }}"
               data-mobile-type="{{ $resolveVideoMime($heroMobileVideoFile) }}"
               @endif
               class="relative z-[1] block w-full h-full transition-opacity duration-300 {{ $hasDedicatedMobileVideo ? 'object-cover object-center md:object-contain lg:object-cover lg:object-center' : 'object-contain lg:object-cover lg:object-center' }}"
               @if($heroPosterUrl) poster="{{ $heroPosterUrl }}" @endif>
            @if(! $heroMobileVideoUrl)
            <source src="{{ $heroPrimaryVideoUrl }}"
                    type="{{ $resolveVideoMime($heroPrimaryVideoFile) }}">
            @endif
        </video>
        @if($heroMobileVideoUrl)
        <noscript>
            <video autoplay muted loop playsinline
                   preload="auto"
                   width="1920"
                   height="1080"
                   aria-hidden="true"
                   class="relative z-[1] block w-full h-full object-cover object-center md:object-contain lg:object-cover lg:object-center"
                   @if($heroPosterUrl) poster="{{ $heroPosterUrl }}" @endif>
                <source src="{{ $heroPrimaryVideoUrl }}"
                        type="{{ $resolveVideoMime($heroPrimaryVideoFile) }}">
            </video>
        </noscript>
        @endif
        <script>
            (() => {
                const video = document.currentScript?.parentElement?.querySelector('[data-hero-video]');
                if (!video) return;
                const onError = () => {
                    video.classList.add('opacity-0');
                    video.dataset.videoState = 'error';
                };
                video.addEventListener('error', onError, true);
                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const saveData = navigator.connection?.saveData === true;
                if (reducedMotion || saveData) {
                    video.pause();
                    video.preload = 'none';
                    video.querySelectorAll('source').forEach((s) => s.removeAttribute('src'));
                    video.removeAttribute('src');
                    video.load();
                    video.classList.add('opacity-0');
                    video.dataset.videoState = 'skipped';
                    return;
                }
                const desktopSrc = video.dataset.desktopSrc;
                const mobileSrc = video.dataset.mobileSrc;
                if (!mobileSrc) {
                    video.dataset.activeSrc = desktopSrc || '';
                    return;
                }
                const isMobile = window.matchMedia('(max-width: 767px)').matches;
                const targetSrc = isMobile ? mobileSrc : desktopSrc;
                const targetType = isMobile ? video.dataset.mobileType : video.dataset.desktopType;
                if (targetSrc && video.dataset.activeSrc !== targetSrc) {
                    const source = document.createElement('source');
                    source.src = targetSrc;
                    if (targetType) source.type = targetType;
                    video.appendChild(source);
                    video.dataset.activeSrc = targetSrc;
                    video.load();
                }
            })();
        </script>
        <div class="{{ $hasDedicatedMobileVideo ? 'hidden md:block lg:hidden' : 'lg:hidden' }} absolute inset-x-0 bottom-0 z-[2] h-16 sm:h-24 bg-gradient-to-t from-[#0d0517] via-[#0d0517]/60 to-transparent pointer-events-none"></div>
    </div>
    @endif

    @if($hasHeroBackgroundMedia)
    <div class="absolute inset-0 bg-black/50 pointer-events-none z-[1]" aria-hidden="true"></div>
    @endif

    @if($hasHeroVideo)
    <div class="{{ $hasDedicatedMobileVideo ? 'block md:hidden lg:block' : 'hidden lg:block' }} absolute inset-x-0 bottom-0 z-[2] h-44 bg-gradient-to-t from-[#08000d]/95 via-[#08000d]/50 to-transparent pointer-events-none" aria-hidden="true"></div>
    @endif

    {{-- Purple radial glow background --}}
    <div class="absolute inset-0 z-[1] pointer-events-none" aria-hidden="true">
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] rounded-full opacity-20"
             style="background: radial-gradient(ellipse at center, #7C3AED 0%, #4C1D95 40%, transparent 70%);">
        </div>
        <div class="lg:hidden absolute bottom-0 left-1/2 -translate-x-1/2 w-[640px] h-[360px] rounded-full opacity-30"
             style="background: radial-gradient(ellipse at center, rgba(152, 0, 239, 0.5) 0%, rgba(76, 29, 149, 0.25) 48%, transparent 76%);">
        </div>
        <div class="absolute top-0 right-0 w-96 h-96 rounded-full opacity-10"
             style="background: radial-gradient(ellipse at center, #8B5CF6 0%, transparent 70%);">
        </div>
    </div>

    {{-- Grid pattern overlay --}}
    <div class="absolute inset-0 z-[1] opacity-[0.03] pointer-events-none" aria-hidden="true"
         style="background-image: linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 60px 60px;">
    </div>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 {{ $hasDedicatedMobileVideo ? 'mt-auto pt-0 pb-8 sm:pb-10 md:mt-0 md:pt-3 md:pb-8' : 'pt-3 pb-8 sm:pt-4 sm:pb-10' }} lg:mt-auto lg:pt-0 lg:pb-10 xl:pb-12 text-center">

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
