<?php
require __DIR__.'/../bootstrap.php';
$success = !empty($_SESSION['success']); $error = !empty($_SESSION['error']);
unset($_SESSION['success'], $_SESSION['error']);
$plans = ['رژیم لاغری','رژیم افزایش وزن','اختلالات تغذیه','رژیم بیماری‌ها','کودک و نوجوان','رژیم ورزشکاری','قبل و پس از جراحی','تغذیه لوله‌ای و وریدی','رژیم کتوژنیک'];
$articles = [
    [3,'شاخص توده بدنی یا BMI به چه معناست؟','image-0017.png'],
    [5,'۹ راه برای تأمین آب بدن و هیدراته ماندن','image-0018.jpg'],
    [4,'باورها و سوالات رایج در مورد تخم مرغ','image-0019.jpg']
];
$reviews = [
    ['حامد', 'دی ماه', 'وزنم زیاد شده بود و احساس خوبی نداشتم ولی از وقتی به مطب خانم دکتر مراجعه کردم با برنامه رژیمشون توی چهار ماه ۹ کیلو وزن کم کردم؛ نه با برنامه‌های فضایی و عجیب بلکه با برنامه‌ای متناسب با شرایط بدنم. خانم دکتر باعث شدن نه‌تنها از نظر جسمی بلکه از لحاظ روحی احساس بهتری داشته باشم و با حرف‌هاشون بهم انگیزه دادن. همه‌چی عالی بود.'],
    ['مهیار', 'آبان ماه', 'برخورد پزشک بسیار عالی بود و با دقت کامل وضعیت جسمانی من را بررسی کردند و بر اساس آن با جزئیات دقیق رژیم مورد نیاز را تجویز کردند.'],
    ['امیرحسین', 'آبان ماه', 'من مشکل اضافه وزن داشتم. از مدتی پیش با ایشون آشنا شدم. در طول این مدت آزمایش‌های متعددی انجام شد و تمام شرایط وزن و سلامت بدن به‌صورت ۱۰ روزه مورد بررسی قرار می‌گرفت. در این مدت ۶ ماهه ۲۰ کیلوگرم کاهش وزن اصولی داشته‌ام؛ بدون افتادگی پوست یا استرچ‌مارک‌های باقی‌مانده. و باز هم برای اصلاح سبک زندگی این ارتباط را ادامه خواهم داد.'],
    ['امین', 'آبان ماه', 'عالی بودن از هر جهت و با دقت به درخواست مراجعه‌کننده گوش میدن و بهترین راه‌حل رو پیشنهاد میدن.'],
    ['فرانک', 'مهر ماه', 'بنده بسیار از روش و برخورد ایشان راضی هستم. برای داشتن رژیم مناسب و موفق و ادامه‌دار باید یک متخصص در همه مراحل همراه شما باشد که ایشان مرتب برنامه‌های شما را پیگیر می‌شوند تا نتیجه مطلوب حاصل شود؛ این راز موفقیت یک برنامه مطلوب است.'],
];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>زی دایت | کلینیک تغذیه زهرا رنجبر</title>
<meta name="description" content="کلینیک تغذیه زی دایت در رفسنجان، برنامه غذایی شخصی‌سازی شده با زهرا رنجبر">
<link rel="icon" href="/assets/image-0002.png"><link rel="stylesheet" href="/css/site.css?v=6">
<script src="/js/jalali.js?v=6" defer></script>
<script src="/js/site.js?v=6" defer></script>
<link rel="stylesheet" href="/css/brand.css?v=6">
</head>
<body>
<header><div class="wrap nav">
    <a class="brand" href="/"><img src="/assets/logo.png" alt="ZeeDiet"><span>کلینیک تغذیه</span></a>
    <nav id="main-nav" aria-label="منوی اصلی"><a href="#about">درباره من</a><a href="#plans">برنامه‌های غذایی</a><a href="#equipment">تجهیزات مطب</a><a href="#articles">مجله تغذیه</a><a href="#contact">تماس با ما</a></nav>
    <div class="nav-actions">
        <a class="button" href="#reservation">رزرو وقت مشاوره ↖</a>
        <button class="menu-toggle" type="button" aria-label="منو" aria-expanded="false" aria-controls="main-nav" hidden><svg class="icon-menu" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg><svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6l-12 12"/></svg></button>
    </div>
</div></header>
<main>
<section class="hero"><div class="wrap hero-grid">
    <div class="hero-copy"><div class="eyebrow"><i></i> کلینیک تخصصی تغذیه زی دایت</div>
    <h1>زی دایت، برای<br><em>زیبا زیستن</em></h1>
    <p>تغذیه‌ای متناسب با شما. با برنامه غذایی شخصی‌سازی شده و همراهی زهرا رنجبر، مسیر سلامتی را آغاز کنید.</p>
    <div class="actions"><a class="button" href="#reservation">رزرو وقت مشاوره <span>↖</span></a><a class="text-link" href="/about.php">درباره من ←</a></div>
    </div>
    <div class="portrait-area">
        <div class="portrait hero-video">
            <img class="video-poster" src="/assets/extra-0056.png" alt="زهرا رنجبر، کارشناس ارشد تغذیه بالینی">
            <button class="video-play" type="button" aria-label="پخش ویدیو معرفی کلینیک زی دایت">
                <span class="play-circle" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l11-6.5-11-6.5Z"/></svg></span>
                <span class="play-label">پخش ویدیو معرفی</span>
            </button>
            <video class="hero-video-player" controls playsinline preload="metadata" poster="/assets/extra-0056.png" hidden>
                <source src="/assets/Dr2.m4v" type="video/mp4">
            </video>
        </div>
        <div class="portrait-note"><span class="note-icon">✳</span><div><strong>زهرا رنجبر</strong><small>کارشناس ارشد تغذیه بالینی</small></div></div>
    </div>
</div></section>
<div class="highlights"><div class="wrap highlight-grid">
    <div><span>۰۱</span><strong>مشاوره تخصصی تغذیه</strong></div>
    <div><span>۰۲</span><strong>برنامه غذایی شخصی</strong></div>
    <div><span>۰۳</span><strong>متناسب با سبک زندگی</strong></div>
</div></div>
<section class="wrap section" id="about">
    <div class="eyebrow"><i></i> درباره کلینیک</div><h2>سلام، من زهرا رنجبر هستم</h2>
    <p class="intro">کارشناس ارشد تغذیه بالینی و رژیم درمان‌گر هستم. در کلینیک تغذیه زی دایت کنار شما هستم تا سبک زندگی سالم و پایدار را بر اساس برنامه غذایی شخصی‌سازی شده تجربه کنید.</p>
    <div class="features">
    <?php $icons = [
        '<path d="M9 3h6M10 3v6l-5 8a3 3 0 0 0 3 4h8a3 3 0 0 0 3-4l-5-8V3M8 15h8"/>',
        '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
        '<path d="M3 12h4l3-7 4 14 3-7h4"/>',
        '<path d="M5 3v7a3 3 0 0 0 6 0V3M8 3v18M19 3c-4 3-4 9-4 11h4m0-11v18"/>'
    ]; foreach ([['روش‌های علمی به‌روز','بر اساس پژوهش‌ها و راهنماهای تغذیه'],['رژیم شخصی‌سازی شده','متناسب با وضعیت جسمانی شما'],['سبک زندگی شما','هماهنگ با سلیقه و شرایط روزمره'],['غذای سفره','با انتخاب‌های آشنا و متنوع']] as $n => [$title,$desc]): ?>
        <div class="feature"><span class="symbol"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons[$n] ?></svg></span><strong><?= esc($title) ?></strong><small><?= esc($desc) ?></small></div>
    <?php endforeach ?>
    </div>
</section>
<section class="section tinted" id="plans"><div class="wrap">
    <div class="eyebrow"><i></i> خدمات زی دایت</div><h2>برنامه‌های غذایی</h2><p>رژیم‌های متناسب با نیازهای متفاوت شما</p>
    <div class="plan-grid"><?php foreach ($plans as $index => $plan): ?>
    <div class="plan"><span class="plan-number"><?= sprintf('%02d', $index+1) ?></span><strong><?= esc($plan) ?></strong></div>
    <?php endforeach ?></div>
    <p><a class="text-link" href="#reservation">برای انتخاب برنامه مناسب، درخواست مشاوره دهید ←</a></p>
</div></section>
<section class="section equipment" id="equipment"><div class="wrap">
    <div class="eyebrow"><i></i> امکانات کلینیک</div>
    <h2>دستگاه‌های لاغری و تجهیزات مطب</h2>
    <p class="intro">با تجهیزات زی دایت آشنا شوید. انتخاب خدمات پس از مشاوره و بررسی شرایط فردی انجام می‌شود.</p>
    <div class="equipment-grid">
    <?php foreach ([
        ['image-0040.jpg','کویتیشن','دستگاه غیرتهاجمی برای خدمات فرم‌دهی موضعی بدن.'],
        ['image-0041.jpg','RF','دستگاه رادیوفرکانسی برای خدمات مراقبت از ظاهر پوست.'],
        ['image-0042.jpg','بادی آنالیز','ارزیابی ترکیب بدن و پیگیری تغییرات شاخص‌های بدنی.'],
        ['image-0043.jpg','آنالیز کوانتومی RNA','از تجهیزات معرفی‌شده در کلینیک. اعتبار تشخیصی این روش اثبات نشده است.']
    ] as [$image,$title,$description]): ?>
        <article class="equipment-card">
            <img src="/assets/<?= esc($image) ?>" alt="<?= esc($title) ?>" loading="lazy">
            <div class="equipment-copy"><h3><?= esc($title) ?></h3><p><?= esc($description) ?></p>
            <a class="text-link" href="#reservation">درخواست مشاوره ←</a></div>
        </article>
    <?php endforeach ?>
    </div>
</div></section>
<section class="section tinted reviews" id="reviews"><div class="wrap reviews-carousel">
    <div class="reviews-head">
        <div class="reviews-intro">
            <div class="eyebrow"><i></i> تجربه مراجعین</div>
            <h2>نظرات مراجعین زی دایت</h2>
            <p class="intro">بخشی از تجربه واقعی مراجعینی که مسیر سلامتی و تناسب اندام خود را با کلینیک تغذیه زی دایت همراه بوده‌اند.</p>
            <div class="carousel-controls">
                <button class="carousel-btn" type="button" data-dir="prev" aria-label="نظر قبلی"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg></button>
                <button class="carousel-btn" type="button" data-dir="next" aria-label="نظر بعدی"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg></button>
            </div>
        </div>
        <div class="reviews-visual">
            <img src="/assets/image-0016.png" alt="رضایت و نظرات مراجعین کلینیک زی دایت" loading="lazy">
        </div>
    </div>
    <div class="reviews-track" role="region" aria-label="کاروسل نظرات مراجعین" tabindex="0">
    <?php foreach ($reviews as $idx => [$author, $month, $text]): ?>
        <article class="review-card">
            <div class="review-top">
                <span class="review-stars" aria-label="۵ ستاره از ۵">★★★★★</span>
                <span class="review-quote" aria-hidden="true">«</span>
            </div>
            <p><?= esc($text) ?></p>
            <div class="review-meta">
                <span class="review-avatar" aria-hidden="true"><?= esc(mb_substr($author, 0, 1)) ?></span>
                <div><strong><?= esc($author) ?></strong><small><?= esc($month) ?></small></div>
            </div>
        </article>
    <?php endforeach ?>
    </div>
    <div class="carousel-dots" role="tablist" aria-label="انتخاب نظر">
    <?php foreach ($reviews as $idx => [$author]): ?>
        <button class="carousel-dot<?= $idx === 0 ? ' is-active' : '' ?>" type="button" data-index="<?= $idx ?>" aria-label="نظر <?= esc($author) ?>" aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"></button>
    <?php endforeach ?>
    </div>
</div></section>
<section class="wrap section" id="articles">
    <div class="eyebrow"><i></i> دانستنی‌ها</div><h2>مجله تغذیه</h2>
    <div class="article-grid"><?php foreach ($articles as [$id,$title,$img]): ?>
    <a class="article" href="/article.php?id=<?= $id ?>"><img src="/assets/<?= $img ?>" alt="" loading="lazy"><strong><?= esc($title) ?></strong><small>مطالعه مطلب ←</small></a>
    <?php endforeach ?></div>
</section>
<section class="section contact" id="reservation"><div class="wrap contact-grid">
    <div id="contact"><div class="eyebrow"><i></i> ارتباط با زی دایت</div><h2>درخواست رزرو مشاوره</h2>
    <ul class="contact-list">
        <li>
            <span class="contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.7-7-11a7 7 0 1 1 14 0c0 5.3-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
            <span>رفسنجان، بلوار جمهوری، ابتدای کوچه ۲</span>
        </li>
        <li>
            <span class="contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg></span>
            <a href="tel:09140618916" dir="ltr">0914 061 8916</a>
        </li>
        <li>
            <span class="contact-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></span>
            <a href="https://instagram.com/zeediet.ir/" target="_blank" rel="noopener noreferrer" dir="ltr">@zeediet.ir</a>
        </li>
    </ul>
    <div class="map-frame">
        <iframe title="map-iframe"
            src="https://neshan.org/maps/iframe/places/e68bc68202945e84f478581d99880293#c30.396-55.989-18z-0p/30.396134735871666/55.9882634983862"
            width="600" height="300" allowfullscreen loading="lazy"></iframe>
    </div></div>
    <form action="/consult.php" method="post" id="reservation-form">
    <h3>اطلاعات درخواست</h3><p>زمان انتخابی پس از بررسی توسط کلینیک تأیید می‌شود.</p>
    <?php if ($success): ?><p role="status">درخواست شما ثبت شد.</p><?php endif ?>
    <?php if ($error): ?><p role="alert">لطفاً اطلاعات و زمان آینده را درست وارد کنید. بین دو درخواست ۳۰ ثانیه فاصله بگذارید.</p><?php endif ?>
    <input type="hidden" name="csrf" value="<?= esc($_SESSION['csrf']) ?>">
    <label>نام و نام خانوادگی<input name="name" required maxlength="120" autocomplete="name"></label>
    <label>شماره همراه<input name="phone" type="tel" dir="ltr" required placeholder="09123456789" autocomplete="tel"></label>
    <div class="fields">
    <div class="picker-field jalali-picker">
    <label>تاریخ پیشنهادی (شمسی)<span class="picker-input"><input type="text" name="date" dir="ltr" inputmode="none" placeholder="۱۴۰۵/۰۱/۰۱" required autocomplete="off" readonly aria-haspopup="dialog" aria-expanded="false" aria-controls="jalali-calendar"><svg class="picker-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span></label>
    <div id="jalali-calendar" class="picker-panel jalali-calendar" role="dialog" aria-label="انتخاب تاریخ شمسی" hidden></div></div>
    <div class="picker-field time-picker">
    <label>ساعت پیشنهادی<span class="picker-input"><input type="text" name="time" dir="ltr" inputmode="none" placeholder="۱۶:۰۰" required autocomplete="off" readonly aria-haspopup="dialog" aria-expanded="false" aria-controls="time-panel"><svg class="picker-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span></label>
    <div id="time-panel" class="picker-panel time-panel" role="dialog" aria-label="انتخاب ساعت" hidden></div></div>
    </div>
    <p id="form-message" role="alert" hidden></p>
    <button class="button" type="submit">ثبت درخواست رزرو ←</button>
    </form>
</div></section>
</main>
<footer><div class="wrap">زی دایت · کلینیک تغذیه زهرا رنجبر</div></footer>
</body></html>
