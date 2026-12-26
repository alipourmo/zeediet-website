<?php
require __DIR__.'/../bootstrap.php';
require __DIR__.'/../layout.php';
$success = !empty($_SESSION['success']); $error = !empty($_SESSION['error']);
unset($_SESSION['success'], $_SESSION['error']);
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
<link rel="icon" href="/assets/image-0002.png"><link rel="stylesheet" href="/css/site.css?v=<?= ASSET_VER ?>">
<script src="/js/jalali.js?v=<?= ASSET_VER ?>" defer></script>
<script src="/js/site.js?v=<?= ASSET_VER ?>" defer></script>
<link rel="stylesheet" href="/css/brand.css?v=<?= ASSET_VER ?>">
</head>
<body>
<?php render_header('home'); ?>
<main>
<section class="hero"><div class="wrap hero-grid">
    <div class="hero-copy"><div class="eyebrow"><i></i> کلینیک تخصصی تغذیه زی دایت</div>
    <h1>زی دایت، برای<br><em>زیبا زیستن</em></h1>
    <p>تغذیه‌ای متناسب با شما. با برنامه غذایی شخصی‌سازی شده و همراهی زهرا رنجبر، مسیر سلامتی را آغاز کنید.</p>
    <div class="actions"><a class="button" href="#reservation"><?= zee_icon('calendar', 19) ?><span>رزرو وقت مشاوره</span></a><a class="text-link" href="/about.php"><?= zee_icon('user', 18) ?><span>درباره من</span></a></div>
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
        <div class="portrait-note"><span class="note-icon"><?= zee_icon('badge', 20) ?></span><div><strong>زهرا رنجبر</strong><small>کارشناس ارشد تغذیه بالینی</small></div></div>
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
    <?php foreach ([
        ['flask','روش‌های علمی به‌روز','بر اساس پژوهش‌ها و راهنماهای تغذیه'],
        ['user','رژیم شخصی‌سازی شده','متناسب با وضعیت جسمانی شما'],
        ['heart-pulse','سبک زندگی شما','هماهنگ با سلیقه و شرایط روزمره'],
        ['utensils','غذای سفره','با انتخاب‌های آشنا و متنوع']
    ] as [$iconName,$title,$desc]): ?>
        <div class="feature"><span class="symbol"><?= zee_icon($iconName, 25) ?></span><strong><?= esc($title) ?></strong><small><?= esc($desc) ?></small></div>
    <?php endforeach ?>
    </div>
</section>
<section class="section tinted" id="plans"><div class="wrap">
    <div class="eyebrow"><i></i> خدمات زی دایت</div>
    <h2>هر بدن، داستان و نیاز تغذیه‌ای منحصربه‌فرد خود را دارد</h2>
    <p class="intro plans-lead">در کلینیک تغذیه زی دایت هیچ نسخه از پیش آماده‌ای وجود ندارد. چه به‌دنبال رسیدن به وزن ایده‌آل باشید، چه کنترل یک شرایط پزشکی خاص را در پیش داشته باشید و چه در یکی از دوران‌های حساس زندگی قرار گرفته باشید، برنامه غذایی شما با تکیه بر دانش تغذیه بالینی، آزمایش‌ها و غذاهای سفره روزمره‌تان طراحی می‌شود.</p>
    <div class="plans-narrative-grid">
        <article class="narrative-card">
            <span class="symbol"><?= zee_icon('heart-pulse', 24) ?></span>
            <h3>تناسب اندام و انرژی پایدار</h3>
            <p>مسیر کاهش وزن، افزایش وزن سالم، تثبیت وزن یا تغذیه ورزشی نباید با گرسنگی و محدودیت‌های طاقت‌فرسا همراه باشد. برنامه شما به‌گونه‌ای تنظیم می‌شود که هم به هدف بدنی خود برسید و هم این نتیجه را در زندگی واقعی حفظ کنید.</p>
        </article>
        <article class="narrative-card">
            <span class="symbol"><?= zee_icon('flask', 24) ?></span>
            <h3>تغذیه درمانی در شرایط پزشکی</h3>
            <p>شرایطی مانند کبد چرب، دیابت، تخمدان پلی‌کیستیک، اختلالات تیروئید و چربی خون به مداخله دقیق و علمی تغذیه نیاز دارند. رژیم درمانی شما همگام با آزمایش‌ها، داروها و روند درمان پزشک معالجتان تنظیم می‌شود.</p>
        </article>
        <article class="narrative-card">
            <span class="symbol"><?= zee_icon('sparkles', 24) ?></span>
            <h3>همراهی در تمام دوران‌های زندگی</h3>
            <p>از پایه‌گذاری عادت‌های سالم در کودکی و رشد نوجوانان تا تغذیه دقیق دوران بارداری، شیردهی و حفظ توان و نشاط در سالمندی؛ در هر فصل از زندگی با رویکردی تخصصی و دلسوزانه کنار شما و خانواده‌تان هستیم.</p>
        </article>
    </div>
    <div class="plans-cta-bar">
        <p>با ۱۰ برنامه غذایی تخصصی و مراحل تنظیم رژیم اختصاصی در زی دایت آشنا شوید.</p>
        <div class="plans-cta-actions">
            <a class="button" href="/plans.php"><?= zee_icon('utensils', 19) ?><span>مشاهده همه برنامه‌های غذایی</span></a>
            <a class="text-link" href="#reservation"><?= zee_icon('calendar', 18) ?><span>درخواست مشاوره برای انتخاب رژیم</span></a>
        </div>
    </div>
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
            <a class="text-link" href="/equipment.php"><?= zee_icon('device', 17) ?><span>جزئیات بیشتر</span></a></div>
        </article>
    <?php endforeach ?>
    </div>
    <p class="section-links"><a class="text-link" href="/equipment.php"><?= zee_icon('device', 18) ?><span>مشاهده صفحه کامل تجهیزات مطب</span></a></p>
</div></section>
<section class="section tinted reviews" id="reviews"><div class="wrap reviews-carousel">
    <div class="reviews-head">
        <div class="reviews-copy">
            <div class="eyebrow"><i></i> تجربه مراجعین</div>
            <h2>نظرات مراجعین زی دایت</h2>
            <p class="intro">بخشی از تجربه واقعی مراجعینی که مسیر سلامتی و تناسب اندام خود را با کلینیک تغذیه زی دایت همراه بوده‌اند.</p>
        </div>
        <div class="reviews-visual">
            <img src="/assets/image-0016.png" alt="رضایت و نظرات مراجعین کلینیک زی دایت" loading="lazy">
        </div>
        <div class="carousel-controls">
            <button class="carousel-btn" type="button" data-dir="prev" aria-label="نظر قبلی"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg></button>
            <button class="carousel-btn" type="button" data-dir="next" aria-label="نظر بعدی"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg></button>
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
    <div class="section-head">
        <div><div class="eyebrow"><i></i> دانستنی‌ها</div><h2>مجله تغذیه</h2></div>
        <a class="text-link" href="/blog.php"><?= zee_icon('book', 18) ?><span>مشاهده همه مقالات</span></a>
    </div>
    <div class="article-grid"><?php foreach ($articles as [$id,$title,$img]): ?>
    <a class="article" href="/article.php?id=<?= $id ?>"><img src="/assets/<?= $img ?>" alt="" loading="lazy"><strong><?= esc($title) ?></strong><small class="article-more"><?= zee_icon('book', 16) ?><span>مطالعه مطلب</span></small></a>
    <?php endforeach ?></div>
</section>
<section class="section contact" id="reservation"><div class="wrap contact-grid">
    <div id="contact"><div class="eyebrow"><i></i> ارتباط با زی دایت</div><h2>درخواست رزرو مشاوره</h2>
    <ul class="contact-list">
        <li>
            <span class="contact-icon" aria-hidden="true"><?= zee_icon('location', 19) ?></span>
            <span>رفسنجان، بلوار جمهوری، ابتدای کوچه ۲</span>
        </li>
        <li>
            <span class="contact-icon" aria-hidden="true"><?= zee_icon('phone', 19) ?></span>
            <a href="tel:09140618916" dir="ltr">0914 061 8916</a>
        </li>
        <li>
            <span class="contact-icon" aria-hidden="true"><?= zee_icon('instagram', 19) ?></span>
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
    <label>تاریخ پیشنهادی (شمسی)<span class="picker-input"><input type="text" name="date" dir="ltr" inputmode="none" placeholder="۱۴۰۵/۰۱/۰۱" required autocomplete="off" readonly aria-haspopup="dialog" aria-expanded="false" aria-controls="jalali-calendar"><?= zee_icon('calendar', 19, 'tp-icon picker-icon') ?></span></label>
    <div id="jalali-calendar" class="picker-panel jalali-calendar" role="dialog" aria-label="انتخاب تاریخ شمسی" hidden></div></div>
    <div class="picker-field time-picker">
    <label>ساعت پیشنهادی<span class="picker-input"><input type="text" name="time" dir="ltr" inputmode="none" placeholder="۱۶:۰۰" required autocomplete="off" readonly aria-haspopup="dialog" aria-expanded="false" aria-controls="time-panel"><?= zee_icon('clock', 19, 'tp-icon picker-icon') ?></span></label>
    <div id="time-panel" class="picker-panel time-panel" role="dialog" aria-label="انتخاب ساعت" hidden></div></div>
    </div>
    <p id="form-message" role="alert" hidden></p>
    <button class="button" type="submit"><?= zee_icon('badge', 19) ?><span class="btn-label">ثبت درخواست رزرو</span></button>
    </form>
</div></section>
</main>
<?php render_footer(); ?>
</body></html>
