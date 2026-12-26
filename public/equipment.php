<?php
require __DIR__.'/../bootstrap.php';
require __DIR__.'/../layout.php';

$devices = [
    [
        'image-0040.jpg',
        'کویتیشن (Cavitation)',
        'هدف‌گیری چربی‌های موضعی مقاوم',
        'اگر با وجود رژیم و ورزش هنوز از چربی‌های موضعی شکم، پهلو یا ران ناراضی هستید، دستگاه غیرتهاجمی کویتیشن می‌تواند در کنار برنامه غذایی به فرم‌دهی موضعی بدن کمک کند.',
        ['غیرتهاجمی و بدون جراحی', 'بدون نیاز به دوران نقاهت', 'مناسب برای چربی‌های موضعی شکم، پهلو و ران', 'مکمل مؤثر در کنار برنامه غذایی شخصی'],
    ],
    [
        'image-0041.jpg',
        'رادیوفرکانسی (RF)',
        'کمک به سفت‌تر شدن و بهبود ظاهر پوست',
        'اگر بعد از کاهش وزن یا بارداری دچار شلی پوست شده‌اید، دستگاه رادیوفرکانسی (RF) می‌تواند به بهبود ظاهر، لطافت و سفتی پوست کمک کند.',
        ['مناسب برای مراقبت از ظاهر پوست پس از کاهش وزن یا بارداری', 'کمک به بهبود ظاهر سلولیت در ناحیه ران و باسن', 'روش غیرتهاجمی همراه با حس گرمای ملایم', 'قابل ترکیب با پروتکل‌های تغذیه‌ای کلینیک'],
    ],
    [
        'image-0042.jpg',
        'بادی آنالیز (Body Analysis)',
        'اندازه‌گیری دقیق چربی، عضله و آب بدن',
        'قبل از شروع هر رژیم، شناخت ترکیب واقعی بدن مهم‌تر از عدد روی ترازو است. دستگاه بادی آنالیز درصد چربی، توده عضلانی، آب بدن، BMI و متابولیسم پایه (BMR) را ارزیابی می‌کند.',
        ['سنجش درصد چربی و توده عضلانی بدن', 'بررسی آب بدن و متابولیسم پایه (BMR)', 'محاسبه شاخص توده بدنی (BMI)', 'پیگیری دقیق تغییرات در طول دوره رژیم'],
    ],
    [
        'image-0043.jpg',
        'آنالیز کوانتومی RNA',
        'از تجهیزات معرفی‌شده در کلینیک',
        'روش سریع و غیرتهاجمی معرفی‌شده در کلینیک؛ توجه داشته باشید که اعتبار تشخیصی این روش از نظر علمی اثبات نشده است و تصمیم‌گیری تغذیه‌ای همواره بر پایه ارزیابی تخصصی و آزمایش‌های معتبر پزشکی انجام می‌شود.',
        ['غیرتهاجمی و بدون درد', 'انجام در چند دقیقه در مطب', 'جایگزین آزمایش‌های خون و تشخیص پزشکی نیست', 'انتخاب خدمات تنها پس از مشاوره فردی انجام می‌شود'],
    ],
];

$journey = [
    ['۰۱', 'مشاوره اولیه', 'گفت‌وگو درباره هدف، سابقه رژیم، شرایط جسمانی و انتظارات شما.'],
    ['۰۲', 'ارزیابی ترکیب بدن', 'بررسی شاخص‌های بدنی با دستگاه بادی آنالیز برای شناخت دقیق وضعیت فعلی.'],
    ['۰۳', 'انتخاب برنامه و دستگاه', 'طراحی رژیم اختصاصی و در صورت نیاز انتخاب پروتکل مناسب (کویتیشن یا RF).'],
    ['۰۴', 'پیگیری مستمر', 'پایش تغییرات سایز و ترکیب بدن در طول جلسات و اصلاح برنامه در صورت نیاز.'],
];

$faqs = [
    ['به چند جلسه نیاز دارم؟', 'تعداد جلسات به شرایط بدن، هدف شما و ارزیابی متخصص بستگی دارد و پس از جلسه مشاوره اولیه مشخص می‌شود.'],
    ['آیا کویتیشن و RF درد دارند؟', 'خیر، این دو روش غیرتهاجمی هستند و معمولاً فقط با گرمای ملایم یا فشار سطحی همراه‌اند، نه درد قابل‌توجه.'],
    ['آیا فقط استفاده از دستگاه بدون رژیم کافی است؟', 'دستگاه‌های لاغری می‌توانند به فرم‌دهی موضعی و بهبود ظاهر پوست کمک کنند، اما ماندگاری نتیجه به اصلاح سبک تغذیه و رعایت برنامه غذایی وابسته است.'],
    ['آیا نتایج دائمی هستند؟', 'در صورت رعایت برنامه غذایی متعادل و حفظ سبک زندگی سالم، نتایج به‌دست‌آمده ماندگاری بسیار بیشتری خواهند داشت.'],
];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>دستگاه‌های لاغری و تجهیزات مطب | کلینیک تغذیه زی دایت</title>
<meta name="description" content="آشنایی با دستگاه‌های لاغری کویتیشن، RF و بادی آنالیز در کلینیک تغذیه زی دایت رفسنجان زیر نظر زهرا رنجبر">
<link rel="icon" href="/assets/image-0002.png"><link rel="stylesheet" href="/css/site.css?v=<?= ASSET_VER ?>">
<script src="/js/site.js?v=<?= ASSET_VER ?>" defer></script>
<link rel="stylesheet" href="/css/brand.css?v=<?= ASSET_VER ?>">
</head>
<body>
<?php render_header('equipment'); ?>
<main>
<section class="hero sub-hero"><div class="wrap sub-hero-inner">
    <div class="eyebrow"><i></i> امکانات کلینیک زی دایت · رفسنجان</div>
    <h1>دستگاه‌های لاغری و <em>تجهیزات مطب</em></h1>
    <p class="intro">در زی دایت، دستگاه‌های لاغری در کنار آنالیز ترکیب بدن و برنامه غذایی اختصاصی به کار گرفته می‌شوند. انتخاب هر خدمت پس از مشاوره و بررسی شرایط فردی شما انجام می‌شود.</p>
    <div class="actions"><a class="button" href="/#reservation"><?= zee_icon('calendar', 19) ?><span>رزرو وقت مشاوره</span></a><a class="text-link" href="#devices-list"><?= zee_icon('device', 18) ?><span>مشاهده تجهیزات</span></a></div>
</div></section>
<section class="wrap section" id="devices-list">
    <div class="eyebrow"><i></i> معرفی تجهیزات</div>
    <h2>دستگاه‌های موجود در کلینیک زی دایت</h2>
    <p class="intro">هر دستگاه برای هدف مشخصی به کار می‌رود؛ مناسب‌ترین ترکیب خدمات برای بدن شما در جلسه مشاوره مشخص می‌شود.</p>
    <div class="device-list">
    <?php foreach ($devices as [$image, $title, $subtitle, $desc, $points]): ?>
        <article class="device-row">
            <div class="device-media"><img src="/assets/<?= esc($image) ?>" alt="<?= esc($title) ?>" loading="lazy"></div>
            <div class="device-body">
                <span class="device-sub"><?= esc($subtitle) ?></span>
                <h3><?= esc($title) ?></h3>
                <p><?= esc($desc) ?></p>
                <ul class="device-points">
                <?php foreach ($points as $pt): ?>
                    <li><?= esc($pt) ?></li>
                <?php endforeach ?>
                </ul>
                <a class="text-link" href="/#reservation"><?= zee_icon('calendar', 17) ?><span>درخواست مشاوره برای این دستگاه</span></a>
            </div>
        </article>
    <?php endforeach ?>
    </div>
</section>
<section class="section tinted"><div class="wrap">
    <div class="eyebrow"><i></i> مسیر خدمات</div>
    <h2>مسیر شما در کلینیک زی دایت</h2>
    <div class="steps-grid">
    <?php foreach ($journey as [$num, $title, $desc]): ?>
        <div class="experience-card">
            <span class="plan-number"><?= esc($num) ?></span>
            <strong><?= esc($title) ?></strong>
            <small><?= esc($desc) ?></small>
        </div>
    <?php endforeach ?>
    </div>
</div></section>
<section class="wrap section">
    <div class="eyebrow"><i></i> سوالات متداول</div>
    <h2>پرسش‌های رایج درباره دستگاه‌های لاغری</h2>
    <div class="faq-list">
    <?php foreach ($faqs as [$q, $a]): ?>
        <details class="faq-item">
            <summary><?= esc($q) ?></summary>
            <p><?= esc($a) ?></p>
        </details>
    <?php endforeach ?>
    </div>
</section>
<section class="section contact"><div class="wrap about-cta">
    <div>
        <div class="eyebrow"><i></i> مشاوره و ارزیابی</div>
        <h2>برای انتخاب بهترین روش متناسب با بدن خود مشورت کنید</h2>
        <p>تمامی پروتکل‌های دستگاهی و برنامه‌های غذایی در کلینیک زی دایت رفسنجان زیر نظر زهرا رنجبر تنظیم می‌شوند.</p>
    </div>
    <div class="about-cta-actions">
        <a class="button" href="/#reservation"><?= zee_icon('calendar', 19) ?><span>رزرو وقت مشاوره</span></a>
        <a class="text-link" href="/plans.php"><?= zee_icon('utensils', 18) ?><span>مشاهده برنامه‌های غذایی</span></a>
    </div>
</div></section>
</main>
<?php render_footer(); ?>
</body></html>
