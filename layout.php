<?php
declare(strict_types=1);

const ASSET_VER = '7';

function render_header(string $active = ''): void
{
    $isHome = $active === 'home';
    $contactHref = $isHome ? '#contact' : '/#contact';
    $reserveHref = $isHome ? '#reservation' : '/#reservation';
    $links = [
        ['about', '/about.php', 'درباره من'],
        ['plans', '/plans.php', 'برنامه‌های غذایی'],
        ['equipment', '/equipment.php', 'تجهیزات مطب'],
        ['blog', '/blog.php', 'مجله تغذیه'],
        ['contact', $contactHref, 'تماس با ما'],
    ];
    echo '<header><div class="wrap nav">'."\n";
    echo '    <a class="brand" href="/"><img src="/assets/logo.png" alt="ZeeDiet"><span>کلینیک تغذیه</span></a>'."\n";
    echo '    <nav id="main-nav" aria-label="منوی اصلی">';
    foreach ($links as [$key, $href, $label]) {
        $current = $active === $key ? ' aria-current="page"' : '';
        echo '<a href="'.esc($href).'"'.$current.'>'.esc($label).'</a>';
    }
    echo "</nav>\n";
    echo '    <div class="nav-actions">'."\n";
    echo '        <a class="button" href="'.esc($reserveHref).'">رزرو وقت مشاوره ↖</a>'."\n";
    echo '        <button class="menu-toggle" type="button" aria-label="منو" aria-expanded="false" aria-controls="main-nav" hidden><svg class="icon-menu" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg><svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6l-12 12"/></svg></button>'."\n";
    echo "    </div>\n";
    echo "</div></header>\n";
}

function render_footer(): void
{
    echo '<footer><div class="wrap">زی دایت · کلینیک تغذیه زهرا رنجبر</div></footer>'."\n";
}
