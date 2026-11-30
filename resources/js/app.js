import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.statCounter = function (finalValue, delay = 0) {
    const rawValue = String(finalValue);
    const valueMatch = rawValue.match(/^(\d+(?:[.,]\d+)?)(.*)$/s);
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const suffix = valueMatch?.[2] ?? '';

    return {
        display: reducedMotion || !valueMatch ? rawValue : `0${suffix}`,
        _done: false,

        init() {
            if (reducedMotion || !valueMatch) {
                this.display = rawValue;

                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !this._done) {
                        this._done = true;
                        observer.disconnect();
                        setTimeout(() => this._start(), delay);
                    }
                });
            }, { threshold: 0.3 });

            observer.observe(this.$el);
        },

        _start() {
            const numericText = valueMatch[1];
            const normalizedNumber = numericText.replace(',', '.');
            const target = Number.parseFloat(normalizedNumber);
            const hasDecimal = normalizedNumber.includes('.');
            const decimalPlaces = hasDecimal ? normalizedNumber.split('.')[1].length : 0;
            const duration = 1400;
            const interval = 50;
            const steps = Math.floor(duration / interval);
            const randomCeiling = Math.max(9, Math.ceil(target * 1.8));
            let step = 0;

            const timer = setInterval(() => {
                step++;

                const progress = step / steps;
                const isSettling = progress >= 0.65;
                const randomValue = Math.random() * randomCeiling;
                const settlingValue = target + (Math.random() - 0.5) * randomCeiling * (1 - progress);
                const nextValue = isSettling ? settlingValue : randomValue;
                const formattedValue = hasDecimal
                    ? Math.max(0, nextValue).toFixed(decimalPlaces)
                    : Math.round(Math.max(0, nextValue));

                this.display = step >= steps
                    ? rawValue
                    : `${formattedValue}${suffix}`;

                if (step >= steps) {
                    clearInterval(timer);
                }
            }, interval);
        },
    };
};

function initHeroVideo() {
    const video = document.querySelector('[data-hero-video]');
    if (!video || video.dataset.videoState === 'skipped' || video.dataset.videoState === 'error') {
        return;
    }

    const hideVideoFallback = (state) => {
        video.classList.add('opacity-0');
        video.dataset.videoState = state;
    };

    const markPlaying = () => {
        if (video.videoWidth > 0 && video.videoHeight > 0) {
            video.classList.remove('opacity-0');
            video.dataset.videoState = 'playing';
        }
    };

    if (video.error || video.networkState === HTMLMediaElement.NETWORK_NO_SOURCE) {
        hideVideoFallback('error');
        return;
    }

    video.addEventListener('error', () => hideVideoFallback('error'), true);
    video.addEventListener('playing', markPlaying);

    const desktopSrc = video.dataset.desktopSrc;
    const mobileSrc = video.dataset.mobileSrc;
    const mobileQuery = window.matchMedia('(max-width: 767px)');

    const syncSourceForViewport = () => {
        if (!mobileSrc) {
            return false;
        }

        const useMobile = mobileQuery.matches;
        const targetSrc = useMobile ? mobileSrc : desktopSrc;
        const targetType = useMobile ? video.dataset.mobileType : video.dataset.desktopType;

        if (!targetSrc || video.dataset.activeSrc === targetSrc) {
            return false;
        }

        video.querySelectorAll('source').forEach((s) => s.remove());
        const source = document.createElement('source');
        source.src = targetSrc;
        if (targetType) {
            source.type = targetType;
        }
        video.appendChild(source);
        video.dataset.activeSrc = targetSrc;
        video.load();

        return true;
    };

    const ensurePlaying = () => {
        if (!video.paused && video.readyState >= 2) {
            markPlaying();
            return;
        }

        const playPromise = video.play();
        if (playPromise && typeof playPromise.catch === 'function') {
            playPromise.catch(() => hideVideoFallback('autoplay-blocked'));
        }
    };

    syncSourceForViewport();
    ensurePlaying();

    if (mobileSrc) {
        mobileQuery.addEventListener('change', () => {
            if (syncSourceForViewport()) {
                ensurePlaying();
            }
        });
    }
}

initHeroVideo();

Alpine.start();
