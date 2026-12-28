(() => {
    'use strict';
    if (!window.Intl) return;

    const formatter = new Intl.DateTimeFormat('en-US-u-ca-persian-nu-latn', {
        year: 'numeric', month: 'numeric', day: 'numeric', timeZone: 'UTC'
    });
    const parts = date => Object.fromEntries(formatter.formatToParts(date)
        .filter(p => p.type !== 'literal').map(p => [p.type, Number(p.value)]));
    const latin = s => String(s).replace(/[۰-۹٠-٩]/g, c => String(c.charCodeAt(0) - (c >= '۰' ? 0x6f0 : 0x660)));
    const persian = s => String(s).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[Number(d)]);
    const pad2 = n => String(n).padStart(2, '0');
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

    const tehranDateFmt = new Intl.DateTimeFormat('en-CA-u-ca-gregory-nu-latn', {
        timeZone: 'Asia/Tehran', year: 'numeric', month: '2-digit', day: '2-digit'
    });
    const tehranTimeFmt = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Tehran', hour: '2-digit', minute: '2-digit', hour12: false
    });

    const todayISO = () => {
        const p = Object.fromEntries(tehranDateFmt.formatToParts(new Date()).map(x => [x.type, x.value]));
        return p.year + '-' + p.month + '-' + p.day;
    };

    const nowTehranHM = () => {
        const p = Object.fromEntries(tehranTimeFmt.formatToParts(new Date()).map(x => [x.type, x.value]));
        const h = p.hour === '24' ? 0 : Number(p.hour);
        return { hour: h, minute: Number(p.minute) };
    };

    window.ZeeCalendar = { toISO, todayISO };

    const closers = [];
    const closeAll = except => closers.forEach(fn => { if (fn !== except) fn(); });

    // --- Jalali Date Picker ---
    const dateRoot = document.querySelector('.jalali-picker');
    const dateInput = dateRoot?.querySelector('input');
    const datePanel = dateRoot?.querySelector('.jalali-calendar');

    if (dateRoot && dateInput && datePanel) {
        const months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
        const weekdays = ['ش','ی','د','س','چ','پ','ج'];
        let current = parts(new Date(todayISO() + 'T12:00:00Z'));

        const closeDate = () => {
            datePanel.hidden = true;
            dateInput.setAttribute('aria-expanded', 'false');
        };
        closers.push(closeDate);

        const renderDate = () => {
            const start = monthStart(current.year, current.month);
            if (start === null) return;
            const selectedISO = toISO(dateInput.value);
            datePanel.replaceChildren();

            const header = document.createElement('div');
            header.className = 'calendar-header';
            const move = delta => {
                current.month += delta;
                if (current.month < 1) { current.month = 12; current.year--; }
                if (current.month > 12) { current.month = 1; current.year++; }
                renderDate();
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
            weekdays.forEach(day => {
                const el = document.createElement('span');
                el.textContent = day;
                grid.append(el);
            });

            const offset = (new Date(start).getUTCDay() + 1) % 7;
            for (let i = 0; i < offset; i++) grid.append(document.createElement('span'));

            const minISO = todayISO();
            for (let i = 0; i < 31; i++) {
                const date = new Date(start + i * dayMs);
                const p = parts(date);
                if (p.year !== current.year || p.month !== current.month) break;
                const iso = date.toISOString().slice(0, 10);
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = persian(p.day);
                button.disabled = iso < minISO;
                if (iso === selectedISO) button.classList.add('is-selected');
                button.onclick = () => {
                    dateInput.value = persian(p.year + '/' + pad2(p.month) + '/' + pad2(p.day));
                    dateInput.dispatchEvent(new Event('input', { bubbles: true }));
                    closeDate();
                };
                grid.append(button);
            }
            datePanel.append(header, grid);
        };

        const openDate = () => {
            closeAll(closeDate);
            const iso = toISO(dateInput.value) || todayISO();
            current = parts(new Date(iso + 'T12:00:00Z'));
            renderDate();
            datePanel.hidden = false;
            dateInput.setAttribute('aria-expanded', 'true');
        };

        dateInput.addEventListener('click', () => {
            if (datePanel.hidden) openDate();
            else closeDate();
        });
        dateInput.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ' || event.key === 'ArrowDown') {
                event.preventDefault();
                openDate();
            } else if (event.key === 'Escape') {
                closeDate();
            }
        });
        dateRoot.addEventListener('keydown', event => {
            if (event.key === 'Escape') { closeDate(); dateInput.focus(); }
        });
    }

    // --- Persian Time Picker ---
    const timeRoot = document.querySelector('.time-picker');
    const timeInput = timeRoot?.querySelector('input');
    const timePanel = timeRoot?.querySelector('.time-panel');

    if (timeRoot && timeInput && timePanel) {
        const MIN_HOUR = 8;
        const MAX_HOUR = 20;
        const minuteChoices = [0, 15, 30, 45];
        let selHour = null;
        let selMinute = null;

        const closeTime = () => {
            timePanel.hidden = true;
            timeInput.setAttribute('aria-expanded', 'false');
        };
        closers.push(closeTime);

        const parseTimeValue = value => {
            const match = latin(value.trim()).match(/^([01][0-9]|2[0-3]):([0-5][0-9])$/);
            return match ? { hour: Number(match[1]), minute: Number(match[2]) } : null;
        };

        const isSelectedDateToday = () => {
            const iso = dateInput ? toISO(dateInput.value) : null;
            return iso === todayISO();
        };

        const isSlotDisabled = (hour, minute, todayFlag, nowHM) => {
            if (hour < MIN_HOUR || hour > MAX_HOUR || (hour === MAX_HOUR && minute > 0)) return true;
            if (!todayFlag) return false;
            return hour < nowHM.hour || (hour === nowHM.hour && minute <= nowHM.minute);
        };

        const isHourDisabled = (hour, todayFlag, nowHM) => {
            return minuteChoices.every(m => isSlotDisabled(hour, m, todayFlag, nowHM));
        };

        const commitTime = (hour, minute) => {
            selHour = hour;
            selMinute = minute;
            timeInput.value = persian(pad2(hour) + ':' + pad2(minute));
            timeInput.dispatchEvent(new Event('input', { bubbles: true }));
        };

        const renderTime = () => {
            const todayFlag = isSelectedDateToday();
            const nowHM = nowTehranHM();
            timePanel.replaceChildren();

            const header = document.createElement('div');
            header.className = 'time-header';
            const title = document.createElement('strong');
            title.textContent = 'انتخاب ساعت';
            const preview = document.createElement('span');
            preview.className = 'time-preview';
            preview.dir = 'ltr';
            preview.textContent = (selHour !== null && selMinute !== null)
                ? persian(pad2(selHour) + ':' + pad2(selMinute))
                : '––:––';
            header.append(title, preview);

            const hourLabel = document.createElement('div');
            hourLabel.className = 'time-section-label';
            hourLabel.textContent = 'ساعت (۸ صبح تا ۸ شب)';

            const hourGrid = document.createElement('div');
            hourGrid.className = 'time-hours';
            for (let h = MIN_HOUR; h <= MAX_HOUR; h++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = persian(pad2(h));
                btn.disabled = isHourDisabled(h, todayFlag, nowHM);
                if (h === selHour && !btn.disabled) btn.classList.add('is-selected');
                btn.onclick = () => {
                    let chosenMin = selMinute;
                    if (chosenMin === null || isSlotDisabled(h, chosenMin, todayFlag, nowHM)) {
                        chosenMin = minuteChoices.find(m => !isSlotDisabled(h, m, todayFlag, nowHM)) ?? 0;
                    }
                    commitTime(h, chosenMin);
                    renderTime();
                };
                hourGrid.append(btn);
            }

            const minLabel = document.createElement('div');
            minLabel.className = 'time-section-label';
            minLabel.textContent = 'دقیقه';

            const minGrid = document.createElement('div');
            minGrid.className = 'time-minutes';
            minuteChoices.forEach(m => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = persian(pad2(m));
                const firstAvailable = (() => {
                    for (let cand = MIN_HOUR; cand <= MAX_HOUR; cand++) {
                        if (!isSlotDisabled(cand, m, todayFlag, nowHM)) return cand;
                    }
                    return null;
                })();
                btn.disabled = selHour !== null
                    ? isSlotDisabled(selHour, m, todayFlag, nowHM)
                    : firstAvailable === null;
                if (m === selMinute && selHour !== null && !btn.disabled) btn.classList.add('is-selected');
                btn.onclick = () => {
                    let h = selHour;
                    if (h === null || isSlotDisabled(h, m, todayFlag, nowHM)) {
                        h = firstAvailable;
                    }
                    if (h !== null) {
                        commitTime(h, m);
                        closeTime();
                    }
                };
                minGrid.append(btn);
            });

            const footer = document.createElement('div');
            footer.className = 'time-footer';
            const doneBtn = document.createElement('button');
            doneBtn.type = 'button';
            doneBtn.className = 'time-done';
            doneBtn.textContent = 'تأیید';
            doneBtn.disabled = selHour === null || selMinute === null || isSlotDisabled(selHour, selMinute, todayFlag, nowHM);
            doneBtn.onclick = closeTime;
            footer.append(doneBtn);

            timePanel.append(header, hourLabel, hourGrid, minLabel, minGrid, footer);
        };

        const openTime = () => {
            closeAll(closeTime);
            const parsed = parseTimeValue(timeInput.value);
            if (parsed) {
                selHour = parsed.hour;
                selMinute = parsed.minute;
            }
            renderTime();
            timePanel.hidden = false;
            timeInput.setAttribute('aria-expanded', 'true');
        };

        timeInput.addEventListener('click', () => {
            if (timePanel.hidden) openTime();
            else closeTime();
        });
        timeInput.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ' || event.key === 'ArrowDown') {
                event.preventDefault();
                openTime();
            } else if (event.key === 'Escape') {
                closeTime();
            }
        });
        timeRoot.addEventListener('keydown', event => {
            if (event.key === 'Escape') { closeTime(); timeInput.focus(); }
        });
    }

    document.addEventListener('click', event => {
        if (dateRoot && !dateRoot.contains(event.target)) {
            if (datePanel && !datePanel.hidden) {
                datePanel.hidden = true;
                dateInput?.setAttribute('aria-expanded', 'false');
            }
        }
        if (timeRoot && !timeRoot.contains(event.target)) {
            if (timePanel && !timePanel.hidden) {
                timePanel.hidden = true;
                timeInput?.setAttribute('aria-expanded', 'false');
            }
        }
    });
})();
