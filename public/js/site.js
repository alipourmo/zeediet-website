(() => {
    'use strict';
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.getElementById('main-nav');
    if (toggle && nav) {
        toggle.hidden = false;
        nav.parentElement?.classList.add('has-menu-toggle');
        const close = () => {
            toggle.setAttribute('aria-expanded', 'false');
            nav.classList.remove('is-open');
        };
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') !== 'true';
            toggle.setAttribute('aria-expanded', String(open));
            nav.classList.toggle('is-open', open);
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
        button.disabled = true;
        button.textContent = 'در حال ثبت درخواست…';
    });
    window.addEventListener('pageshow', () => {
        const button = form.querySelector('button[type="submit"]');
        button.disabled = false;
        button.textContent = 'ثبت درخواست رزرو ←';
    });
})();
