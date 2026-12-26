<?php
require __DIR__.'/../bootstrap.php';
require __DIR__.'/../layout.php';
$hospitals = [
    ['۰۱', 'بیمارستان نمازی شیراز', 'تجربه بالینی تغذیه و رژیم‌درمانی بیماران بستری و سرپایی'],
    ['۰۲', 'بیمارستان سعدی', 'ارزیابی تغذیه‌ای و تنظیم برنامه غذایی متناسب با شرایط بالینی'],
    ['۰۳', 'بیمارستان انکولوژی امید', 'حمایت تغذیه‌ای تخصصی در کنار روند درمان بیماران'],
    ['۰۴', 'درمانگاه امام رضا شیراز', 'مشاوره تغذیه، پایش روند درمان و رژیم‌درمانی تخصصی'],
];
$specialties = [
    'دیابت',
    'فشار خون',
    'چربی خون',
    'کبد چرب',
    'تیروئید',
    'اختلالات غذا خوردن',
    'افسردگی و اختلالات خواب',
    'تنبلی تخمدان (PCOS)',
    'ناباروری',
    'بیماری‌های خودایمنی',
    'بیماری‌های متابولیک',
    'تغذیه ورزشکاران',
    'بارداری و شیردهی',
    'تناسب اندام و کنترل وزن',
];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>درباره من | زهرا رنجبر - کلینیک تغذیه زی دایت</title>
<meta name="description" content="آشنایی با زهرا رنجبر، کارشناس ارشد تغذیه بالینی و رژیم درمان‌گر (شماره نظام پزشکی ت-۹۱۹۲) در کلینیک تغذیه زی دایت رفسنجان">
<link rel="icon" href="/assets/image-0002.png"><link rel="stylesheet" href="/css/site.css?v=<?= ASSET_VER ?>">
<script src="/js/site.js?v=<?= ASSET_VER ?>" defer></script>
<link rel="stylesheet" href="/css/brand.css?v=<?= ASSET_VER ?>">
</head>
<body>
<?php render_header('about'); ?>
<main>
<section class="hero about-hero"><div class="wrap hero-grid">
    <div class="hero-copy">
        <div class="eyebrow"><i></i> درباره من · شماره نظام پزشکی ت-۹۱۹۲</div>
        <h1>من <em>زهرا رنجبر</em> هستم!</h1>
        <p>کارشناس ارشد تغذیه بالینی و رژیم درمان‌گر (RD). در کلینیک تغذیه زی دایت کنار شما هستم تا سبک زندگی سالم و پایدار را بر اساس برنامه‌های غذایی شخصی‌سازی‌شده خودتان تجربه کنید.</p>
        <div class="actions"><a class="button" href="/#reservation"><?= zee_icon('calendar', 19) ?><span>رزرو وقت مشاوره</span></a><a class="text-link" href="/"><?= zee_icon('home', 18) ?><span>بازگشت به صفحه اصلی</span></a></div>
    </div>
    <div class="portrait-area">
        <div class="portrait"><img src="/assets/extra-0008.png" alt="زهرا رنجبر، کارشناس ارشد تغذیه بالینی"></div>
        <div class="portrait-note"><span class="note-icon"><?= zee_icon('badge', 20) ?></span><div><strong>زهرا رنجبر</strong><small>کارشناس ارشد تغذیه بالینی · نظام پزشکی ت-۹۱۹۲</small></div></div>
    </div>
</div></section>
<div class="highlights"><div class="wrap highlight-grid">
    <div><span>۰۱</span><strong>بیش از ۲٬۰۰۰ رژیم موفق</strong></div>
    <div><span>۰۲</span><strong>بیش از ۸ سال مسیر تخصصی تغذیه</strong></div>
    <div><span>۰۳</span><strong>شماره نظام پزشکی ت-۹۱۹۲</strong></div>
</div></div>
<section class="wrap section">
    <div class="about-story">
        <div class="about-text">
            <div class="eyebrow"><i></i> چرا زی دایت؟</div>
            <h2>همراه شما، قدم به قدم</h2>
            <p>شاید انتخاب غذا و داشتن رژیم همیشه برای بسیاری از ما چالش‌برانگیز بوده باشد؛ به‌خصوص با وجود رژیم‌های گیج‌کننده و تبلیغات ترکیبات معجزه‌آسا. اما در زی دایت با به‌روزترین متدهای علمی و ثابت‌شده دنیا، برنامه غذایی و سبک زندگی متناسب با سن، جنس، آنتروپومتری، بیماری‌های زمینه‌ای و میزان فعالیت بدنی شما تنظیم می‌شود.</p>
            <p>فعالیت خودم را از سال ۱۳۹۹ به‌صورت آنلاین آغاز کردم و تاکنون بیش از ۲٬۰۰۰ برنامه غذایی موفق به‌صورت آنلاین و حضوری در درمانگاه‌ها، بیمارستان‌ها و مراکز بهداشتی ارائه کرده‌ام. هدف من این است که بدون محدودیت‌های غیر‌اصولی، احساس گرسنگی یا طعم‌های ناخوشایند، با غذای سر سفره و خوشمزه، تغییر قابل اجرا و ماندگاری در سبک زندگی شما ایجاد شود.</p>
            <p>در کلینیک تغذیه و لاغری زی دایت، علاوه بر رژیم‌درمانی تخصصی، اندازه‌گیری‌های تن‌سنجی با دستگاه بادی آنالیز انجام می‌شود و دستگاه‌های غیرتهاجمی RF و کویتیشن نیز در صورت نیاز و پس از مشاوره فردی در دسترس شما قرار دارند.</p>
        </div>
        <figure class="about-photo">
            <img src="/assets/image-0049.jpg" alt="تغذیه سالم و برنامه غذایی متنوع در کلینیک زی دایت" loading="lazy">
        </figure>
    </div>
</section>
<section class="section tinted"><div class="wrap">
    <div class="eyebrow"><i></i> تجربه بالینی</div>
    <h2>سوابق حضور در مراکز درمانی</h2>
    <p class="intro">مسیر حرفه‌ای من بیش از ۸ سال پیش در رشته تغذیه آغاز شد و افتخار حضور و فعالیت در مراکز درمانی و بیمارستان‌های معتبر را داشته‌ام.</p>
    <div class="experience-grid">
    <?php foreach ($hospitals as [$num, $name, $desc]): ?>
        <div class="experience-card">
            <span class="plan-number"><?= esc($num) ?></span>
            <strong><?= esc($name) ?></strong>
            <small><?= esc($desc) ?></small>
        </div>
    <?php endforeach ?>
    </div>
</div></section>
<section class="wrap section">
    <div class="eyebrow"><i></i> رژیم‌درمانی تخصصی</div>
    <h2>حوزه‌های تخصصی و شرایط ویژه</h2>
    <p class="intro">اگر بیماری خاصی دارید یا در شرایط ویژه مانند ورزش حرفه‌ای، بارداری یا شیردهی هستید، برنامه غذایی شما دقیقاً مطابق با وضعیت و نیازهای بدنی خودتان طراحی می‌شود.</p>
    <div class="specialty-list">
    <?php foreach ($specialties as $item): ?>
        <span class="specialty-tag"><?= esc($item) ?></span>
    <?php endforeach ?>
    </div>
    <p class="about-links"><a class="text-link" href="/plans.php"><?= zee_icon('utensils', 18) ?><span>مشاهده برنامه‌های غذایی</span></a><a class="text-link" href="/equipment.php"><?= zee_icon('device', 18) ?><span>آشنایی با تجهیزات مطب</span></a></p>
</section>
<section class="section contact"><div class="wrap about-cta">
    <div>
        <div class="eyebrow"><i></i> آغاز مسیر سلامتی</div>
        <h2>آماده یک تغییر مثبت و پایدار هستید؟</h2>
        <p>این سفر به سوی زندگی سالم‌تر و شادتر را با زی دایت آغاز کنید. برای بررسی شرایط فردی و تعیین برنامه مناسب، وقت مشاوره خود را رزرو کنید.</p>
        <p class="about-signature"><strong>زهرا رنجبر</strong> · رژیم درمان‌گر و کارشناس ارشد تغذیه بالینی · شماره نظام پزشکی ت-۹۱۹۲</p>
    </div>
    <div class="about-cta-actions">
        <a class="button" href="/#reservation"><?= zee_icon('calendar', 19) ?><span>رزرو وقت مشاوره</span></a>
        <a class="text-link" href="tel:09140618916" dir="ltr"><?= zee_icon('phone', 18) ?><span>0914 061 8916</span></a>
    </div>
</div></section>
</main>
<?php render_footer(); ?>
</body></html>
