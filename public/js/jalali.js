(() => {
    'use strict';
    const root = document.querySelector('.jalali-picker');
    if (!root || !window.Intl) return;
    const input = root.querySelector('input');
    const toggle = root.querySelector('.calendar-toggle');
    const panel = root.querySelector('.jalali-calendar');
    const formatter = new Intl.DateTimeFormat('en-US-u-ca-persian-nu-latn', {
        year: 'numeric', month: 'numeric', day: 'numeric', timeZone: 'UTC'
    });
    const parts = date => Object.fromEntries(formatter.formatToParts(date)
        .filter(p => p.type !== 'literal').map(p => [p.type, Number(p.value)]));
    const latin = s => s.replace(/[۰-۹٠-٩]/g, c => String(c.charCodeAt(0) - (c >= '۰' ? 0x6f0 : 0x660)));
    const persian = s => String(s).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[Number(d)]);
    const dayMs = 86400000;
    const monthStart = (year, month) => {
        const start = Date.UTC(year + 621, 0, 1);
        for (let t = start; t < start + 500 * dayMs; t += dayMs) {
            const p = parts(new Date(t));
            if (p.year === year && p.month === month && p.day === 1) return t;
        }
        return null;
    };
    const toISO = value => {
        const match = latin(value.trim()).match(/^(\d{4})[./-](\d{1,2})[./-](\d{1,2})$/);
        if (!match) return null;
        const [, y, m, d] = match.map(Number);
        if (y < 1300 || y > 1499 || m < 1 || m > 12 || d < 1 || d > 31) return null;
        const start = monthStart(y, m);
        if (start === null) return null;
        const date = new Date(start + (d - 1) * dayMs);
        const p = parts(date);
        return p.year === y && p.month === m && p.day === d ? date.toISOString().slice(0, 10) : null;
    };
    const tehran = new Intl.DateTimeFormat('en-CA-u-ca-gregory-nu-latn', {
        timeZone: 'Asia/Tehran', year: 'numeric', month: '2-digit', day: '2-digit'
    });
    const todayISO = () => {
        const p = Object.fromEntries(tehran.formatToParts(new Date()).map(x => [x.type, x.value]));
        return p.year + '-' + p.month + '-' + p.day;
    };
    window.ZeeCalendar = { toISO, todayISO };
    const months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
    const weekdays = ['ش','ی','د','س','چ','پ','ج'];
    let current = parts(new Date(todayISO() + 'T12:00:00Z'));
    const close = () => { panel.hidden = true; toggle.setAttribute('aria-expanded', 'false'); };
    const render = () => {
        const start = monthStart(current.year, current.month);
        if (start === null) return;
        panel.replaceChildren();
        const header = document.createElement('div');
        header.className = 'calendar-header';
        const move = delta => {
            current.month += delta;
            if (current.month < 1) { current.month = 12; current.year--; }
            if (current.month > 12) { current.month = 1; current.year++; }
            render();
        };
        const previous = document.createElement('button');
        previous.type = 'button'; previous.textContent = '‹'; previous.setAttribute('aria-label', 'ماه قبل');
        previous.onclick = () => move(-1);
        const next = document.createElement('button');
        next.type = 'button'; next.textContent = '›'; next.setAttribute('aria-label', 'ماه بعد');
        next.onclick = () => move(1);
        const title = document.createElement('strong');
        title.textContent = months[current.month - 1] + ' ' + persian(current.year);
        header.append(previous, title, next);
        const grid = document.createElement('div');
        grid.className = 'calendar-grid';
        weekdays.forEach(day => { const el = document.createElement('span'); el.textContent = day; grid.append(el); });
        const offset = (new Date(start).getUTCDay() + 1) % 7;
        for (let i = 0; i < offset; i++) grid.append(document.createElement('span'));
        for (let i = 0; i < 31; i++) {
            const date = new Date(start + i * dayMs);
            const p = parts(date);
            if (p.year !== current.year || p.month !== current.month) break;
            const button = document.createElement('button');
            button.type = 'button'; button.textContent = persian(p.day);
            button.disabled = date.toISOString().slice(0,10) < todayISO();
            button.onclick = () => {
                input.value = persian(p.year + '/' + String(p.month).padStart(2,'0') + '/' + String(p.day).padStart(2,'0'));
                input.dispatchEvent(new Event('input', { bubbles: true }));
                close(); input.focus();
            };
            grid.append(button);
        }
        panel.append(header, grid);
    };
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        if (!panel.hidden) { close(); return; }
        const iso = toISO(input.value) || todayISO();
        current = parts(new Date(iso + 'T12:00:00Z'));
        render(); panel.hidden = false; toggle.setAttribute('aria-expanded', 'true');
    });
    document.addEventListener('click', event => { if (!root.contains(event.target)) close(); });
    root.addEventListener('keydown', event => { if (event.key === 'Escape') { close(); toggle.focus(); } });
})();
