(() => {
    'use strict';
    const siteHeader = document.querySelector('header');
    if (siteHeader) {
        const updateSticky = () => {
            siteHeader.classList.toggle('is-sticky', window.scrollY > 120);
        };
        updateSticky();
        window.addEventListener('scroll', updateSticky, { passive: true });
    }
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.getElementById('main-nav');
    if (toggle && nav) {
        toggle.hidden = false;
        nav.parentElement?.classList.add('has-menu-toggle');
        const header = nav.closest('header');
        const closeBtn = nav.querySelector('.menu-close');
        const setOpen = open => {
            toggle.setAttribute('aria-expanded', String(open));
            nav.classList.toggle('is-open', open);
            header?.classList.toggle('menu-open', open);
            document.body.classList.toggle('menu-locked', open);
        };
        const close = () => setOpen(false);
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') !== 'true';
            setOpen(open);
            if (open) closeBtn?.focus();
        });
        closeBtn?.addEventListener('click', () => {
            close();
            toggle.focus();
        });
        nav.addEventListener('click', event => {
            if (event.target.closest('a')) close();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                close();
                toggle.focus();
            }
        });
        window.matchMedia('(min-width: 801px)').addEventListener('change', close);
    }
    const heroVideo = document.querySelector('.hero-video');
    if (heroVideo) {
        const poster = heroVideo.querySelector('.video-poster');
        const playBtn = heroVideo.querySelector('.video-play');
        const player = heroVideo.querySelector('.hero-video-player');
        const area = heroVideo.closest('.portrait-area');
        const showCover = () => {
            if (player) {
                player.pause();
                player.hidden = true;
            }
            if (poster) poster.hidden = false;
            if (playBtn) playBtn.hidden = false;
            area?.classList.remove('is-playing');
        };
        const startVideo = () => {
            if (!player) return;
            if (poster) poster.hidden = true;
            if (playBtn) playBtn.hidden = true;
            player.hidden = false;
            area?.classList.add('is-playing');
            const p = player.play();
            if (p && typeof p.catch === 'function') {
                p.catch(() => {});
            }
        };
        playBtn?.addEventListener('click', startVideo);
        poster?.addEventListener('click', startVideo);
        player?.addEventListener('ended', showCover);
    }

    const carousel = document.querySelector('.reviews-carousel');
    if (carousel) {
        const track = carousel.querySelector('.reviews-track');
        const cards = Array.from(carousel.querySelectorAll('.review-card'));
        const dots = Array.from(carousel.querySelectorAll('.carousel-dot'));
        const prevBtn = carousel.querySelector('[data-dir="prev"]');
        const nextBtn = carousel.querySelector('[data-dir="next"]');
        let currentIndex = 0;

        const setActiveDot = index => {
            currentIndex = index;
            dots.forEach((dot, i) => {
                const active = i === index;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-selected', String(active));
            });
        };

        const scrollToIndex = index => {
            if (!track || !cards.length) return;
            const target = ((index % cards.length) + cards.length) % cards.length;
            const card = cards[target];
            const delta = card.getBoundingClientRect().right - track.getBoundingClientRect().right;
            track.scrollBy({ left: delta, behavior: 'smooth' });
            setActiveDot(target);
        };

        prevBtn?.addEventListener('click', () => scrollToIndex(currentIndex - 1));
        nextBtn?.addEventListener('click', () => scrollToIndex(currentIndex + 1));
        dots.forEach((dot, i) => dot.addEventListener('click', () => scrollToIndex(i)));

        let scrollTimer = null;
        track?.addEventListener('scroll', () => {
            clearTimeout(scrollTimer);
            scrollTimer = setTimeout(() => {
                const trackRight = track.getBoundingClientRect().right;
                let bestIdx = 0;
                let bestDist = Infinity;
                cards.forEach((card, i) => {
                    const dist = Math.abs(card.getBoundingClientRect().right - trackRight);
                    if (dist < bestDist) {
                        bestDist = dist;
                        bestIdx = i;
                    }
                });
                setActiveDot(bestIdx);
            }, 80);
        }, { passive: true });

        track?.addEventListener('keydown', event => {
            if (event.key === 'ArrowLeft') { event.preventDefault(); scrollToIndex(currentIndex + 1); }
            if (event.key === 'ArrowRight') { event.preventDefault(); scrollToIndex(currentIndex - 1); }
        });
    }

    const form = document.getElementById('reservation-form');
    if (!form) return;
    const normalize = value => value.replace(/[۰-۹٠-٩]/g, digit => {
        const code = digit.charCodeAt(0);
        return String(code >= 0x6f0 ? code - 0x6f0 : code - 0x660);
    });
    form.addEventListener('submit', event => {
        const phone = form.elements.phone;
        phone.value = normalize(phone.value.trim());
        const message = document.getElementById('form-message');
        const date = window.ZeeCalendar?.toISO(form.elements.date.value);
        const time = normalize(form.elements.time.value.trim());
        const validTime = /^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/.test(time) && time >= '08:00' && time <= '20:00';
        const requested = date && validTime ? new Date(date + 'T' + time + ':00+03:30') : null;
        if (!/^09[0-9]{9}$/.test(phone.value) || !date || !validTime || !requested || !Number.isFinite(requested.getTime()) || requested <= new Date()) {
            event.preventDefault();
            message.textContent = 'شماره همراه و زمان آینده (بین ساعت ۸ صبح تا ۸ شب) را به‌درستی وارد کنید.';
            message.hidden = false;
            return;
        }
        message.hidden = true;
        const button = form.querySelector('button[type="submit"]');
        const label = button.querySelector('.btn-label') || button;
        button.disabled = true;
        label.textContent = 'در حال ثبت درخواست…';
    });
    window.addEventListener('pageshow', () => {
        const button = form.querySelector('button[type="submit"]');
        const label = button.querySelector('.btn-label') || button;
        button.disabled = false;
        label.textContent = 'ثبت درخواست رزرو';
    });
})();
