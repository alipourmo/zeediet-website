<?php
declare(strict_types=1);

const ASSET_VER = '11';

/**
 * Render a Thumbprint-inspired duotone rounded-line SVG icon styled via
 * --icon-primary (stroke) and --icon-accent (duotone fill).
 */
function zee_icon(string $name, int $size = 20, string $class = 'tp-icon'): string
{
    $shapes = [
        'user' => '<circle class="tp-duo" cx="12" cy="8.2" r="4"/><path class="tp-duo" d="M5.5 19.5c0-3.2 2.9-5.5 6.5-5.5s6.5 2.3 6.5 5.5a1.5 1.5 0 0 1-1.5 1.5H7a1.5 1.5 0 0 1-1.5-1.5Z"/><circle cx="12" cy="8.2" r="3.6"/><path d="M5.5 19.8c.4-3.3 3.1-5.6 6.5-5.6s6.1 2.3 6.5 5.6"/>',
        'utensils' => '<path class="tp-duo" d="M4.5 12.5h15a7.5 7.5 0 0 1-15 0Z"/><path d="M4.5 12.5h15a7.5 7.5 0 0 1-15 0Z"/><path d="M9 19.5h6M12 4.5c2.2 0 4 1.6 4 3.8 0 1.4-.6 2.5-1.6 3.2M9.2 6.8c-.7.9-1.1 2-.9 3.2"/>',
        'device' => '<rect class="tp-duo" x="3.5" y="4.5" width="17" height="12.5" rx="3.2"/><rect x="3.5" y="4.5" width="17" height="12.5" rx="3.2"/><path d="M6.8 11h2.4l1.6-3.2 2.2 6 1.6-2.8h2.6M9 20h6M12 17v3"/>',
        'book' => '<path class="tp-duo" d="M4 6.5A2.5 2.5 0 0 1 6.5 4H12v15.5H6.5A2.5 2.5 0 0 0 4 21V6.5Z"/><path d="M12 5.2c-1.5-1-3.5-1.4-5.7-1.2A2.3 2.3 0 0 0 4 6.3v12.4c0 .7.6 1.2 1.3 1.1 2.2-.3 4.5.1 6.7 1.2 2.2-1.1 4.5-1.5 6.7-1.2.7.1 1.3-.4 1.3-1.1V6.3A2.3 2.3 0 0 0 17.7 4c-2.2-.2-4.2.2-5.7 1.2Z"/><path d="M12 5.2V21"/>',
        'phone' => '<path class="tp-duo" d="M7.5 3.8c1.1 0 2 .8 2.2 1.9l.5 2.4c.1.7-.1 1.5-.7 2l-1.2 1.1a13.5 13.5 0 0 0 4.5 4.5l1.1-1.2c.5-.6 1.3-.8 2-.7l2.4.5c1.1.2 1.9 1.1 1.9 2.2v1.7c0 1.2-1 2.1-2.2 2A17.8 17.8 0 0 1 3.8 6c-.1-1.2.8-2.2 2-2.2h1.7Z"/><path d="M7.5 3.8c1.1 0 2 .8 2.2 1.9l.5 2.4c.1.7-.1 1.5-.7 2l-1.2 1.1a13.5 13.5 0 0 0 4.5 4.5l1.1-1.2c.5-.6 1.3-.8 2-.7l2.4.5c1.1.2 1.9 1.1 1.9 2.2v1.7c0 1.2-1 2.1-2.2 2A17.8 17.8 0 0 1 3.8 6c-.1-1.2.8-2.2 2-2.2h1.7Z"/>',
        'flask' => '<path class="tp-duo" d="M7.2 14.5h9.6l2.1 3.4A2.5 2.5 0 0 1 16.8 21H7.2a2.5 2.5 0 0 1-2.1-3.1l2.1-3.4Z"/><path d="M9 3.5h6M10 3.5v5.8L5.2 17a2.8 2.8 0 0 0 2.4 4h8.8a2.8 2.8 0 0 0 2.4-4L14 9.3V3.5M7.5 14.5h9"/>',
        'heart-pulse' => '<path class="tp-duo" d="M12 20.5S4 15.2 4 9.6A4.6 4.6 0 0 1 12 6.8a4.6 4.6 0 0 1 8 2.8c0 5.6-8 10.9-8 10.9Z"/><path d="M12 20.5S4 15.2 4 9.6A4.6 4.6 0 0 1 12 6.8a4.6 4.6 0 0 1 8 2.8c0 5.6-8 10.9-8 10.9Z"/><path d="M7.2 11.8h2.3l1.3-2.6 2 4.8 1.4-2.2h2.6"/>',
        'location' => '<path class="tp-duo" d="M12 21.2s-6.8-5.3-6.8-10.7a6.8 6.8 0 1 1 13.6 0c0 5.4-6.8 10.7-6.8 10.7Z"/><path d="M12 21.2s-6.8-5.3-6.8-10.7a6.8 6.8 0 1 1 13.6 0c0 5.4-6.8 10.7-6.8 10.7Z"/><circle cx="12" cy="10.2" r="2.4"/>',
        'instagram' => '<rect class="tp-duo" x="3.5" y="3.5" width="17" height="17" rx="5"/><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle class="tp-dot" cx="17.2" cy="6.8" r="1.1"/>',
        'calendar' => '<path class="tp-duo" d="M3.8 8.2A2.4 2.4 0 0 1 6.2 5.8h11.6a2.4 2.4 0 0 1 2.4 2.4v2.3H3.8V8.2Z"/><rect x="3.8" y="5.5" width="16.4" height="14.7" rx="2.8"/><path d="M8.2 3.5v3.6M15.8 3.5v3.6M3.8 10.5h16.4M8.5 14.8h2.5"/>',
        'clock' => '<circle class="tp-duo" cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v4.8l3.2 2"/>',
        'badge' => '<circle class="tp-duo" cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="8.5"/><path d="M8.5 12.3l2.3 2.3 4.8-5"/>',
        'home' => '<path class="tp-duo" d="M5 11.2 12 5.2l7 6v7.3a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7.3Z"/><path d="M3.8 11.4 12 4.5l8.2 6.9M5.8 10.5v8a2 2 0 0 0 2 2h8.4a2 2 0 0 0 2-2v-8"/><path d="M10 20.5v-5.2a2 2 0 0 1 4 0v5.2"/>',
        'sparkles' => '<path class="tp-duo" d="M11 3.8c.5 3.6 2.1 5.2 5.7 5.7-3.6.5-5.2 2.1-5.7 5.7-.5-3.6-2.1-5.2-5.7-5.7 3.6-.5 5.2-2.1 5.7-5.7Z"/><path d="M11 3.8c.5 3.6 2.1 5.2 5.7 5.7-3.6.5-5.2 2.1-5.7 5.7-.5-3.6-2.1-5.2-5.7-5.7 3.6-.5 5.2-2.1 5.7-5.7Z"/><path d="M18.2 14.5c.3 1.8 1 2.5 2.8 2.8-1.8.3-2.5 1-2.8 2.8-.3-1.8-1-2.5-2.8-2.8 1.8-.3 2.5-1 2.8-2.8Z"/>',
    ];
    $body = $shapes[$name] ?? '';
    return '<svg class="'.esc($class).'" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$body.'</svg>';
}

function render_header(string $active = ''): void
{
    $isHome = $active === 'home';
    $contactHref = $isHome ? '#contact' : '/#contact';
    $reserveHref = $isHome ? '#reservation' : '/#reservation';
    $links = [
        ['about', '/about.php', 'درباره من', 'user'],
        ['plans', '/plans.php', 'برنامه‌های غذایی', 'utensils'],
        ['equipment', '/equipment.php', 'تجهیزات مطب', 'device'],
        ['blog', '/blog.php', 'مجله تغذیه', 'book'],
        ['contact', $contactHref, 'تماس با ما', 'phone'],
    ];
    echo '<header><div class="wrap nav">'."\n";
    echo '    <a class="brand" href="/"><img src="/assets/logo.png" alt="ZeeDiet"><span>کلینیک تغذیه</span></a>'."\n";
    echo '    <nav id="main-nav" aria-label="منوی اصلی">';
    echo '<button class="menu-close" type="button" aria-label="بستن منو"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6l-12 12"/></svg></button>';
    foreach ($links as [$key, $href, $label, $icon]) {
        $current = $active === $key ? ' aria-current="page"' : '';
        echo '<a href="'.esc($href).'"'.$current.'>'.zee_icon($icon, 19, 'tp-icon nav-icon').'<span>'.esc($label).'</span></a>';
    }
    echo "</nav>\n";
    echo '    <div class="nav-actions">'."\n";
    echo '        <a class="button header-reserve" href="'.esc($reserveHref).'">'.zee_icon('calendar', 18).'<span>رزرو وقت مشاوره</span></a>'."\n";
    echo '        <button class="menu-toggle" type="button" aria-label="منو" aria-expanded="false" aria-controls="main-nav" hidden><svg class="icon-menu" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg><svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6l-12 12"/></svg></button>'."\n";
    echo "    </div>\n";
    echo "</div></header>\n";
}

function render_footer(): void
{
    echo '<footer><div class="wrap">زی دایت · کلینیک تغذیه زهرا رنجبر</div></footer>'."\n";
}
