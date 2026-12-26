<?php
require __DIR__.'/../bootstrap.php';
require __DIR__.'/../layout.php';

$posts = [
    [
        3,
        'شاخص توده بدنی یا BMI به چه معناست؟',
        'image-0017.png',
        'ارزیابی بدن',
        '۵ دقیقه مطالعه',
        'شاخص توده بدنی (BMI) عددی است که از نسبت وزن و قد به دست می‌آید و به‌عنوان یکی از شاخص‌های اولیه برای بررسی محدوده وزن سالم و ارزیابی وضعیت بدنی به کار می‌رود.',
    ],
    [
        5,
        '۹ راه برای تأمین آب بدن و هیدراته ماندن',
        'image-0018.jpg',
        'سبک زندگی سالم',
        '۴ دقیقه مطالعه',
        'نوشیدن آب کافی به‌خصوص در روزهای گرم و هنگام رعایت برنامه غذایی اهمیت بالایی دارد. در این مطلب با ۹ راهکار ساده و عملی برای هیدراته نگه‌داشتن بدن آشنا می‌شوید.',
    ],
    [
        4,
        'باورها و سوالات رایج در مورد تخم مرغ',
        'image-0019.jpg',
        'دانستنی‌های تغذیه',
        '۴ دقیقه مطالعه',
        'تخم‌مرغ سفید یا قهوه‌ای؟ تأثیر تخم‌مرغ بر کلسترول خون و بهترین شیوه مصرف آن در برنامه غذایی روزمره؛ پاسخ علمی به رایج‌ترین پرسش‌ها درباره این ماده غذایی مغذی.',
    ],
];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>مجله تغذیه و مقالات آموزشی | کلینیک تغذیه زی دایت</title>
<meta name="description" content="مقالات علمی و دانستنی‌های کاربردی تغذیه، تناسب اندام و سبک زندگی سالم در مجله تغذیه زی دایت">
<link rel="icon" href="/assets/image-0002.png"><link rel="stylesheet" href="/css/site.css?v=<?= ASSET_VER ?>">
<script src="/js/site.js?v=<?= ASSET_VER ?>" defer></script>
<link rel="stylesheet" href="/css/brand.css?v=<?= ASSET_VER ?>">
</head>
<body>
<?php render_header('blog'); ?>
<main>
<section class="hero sub-hero"><div class="wrap sub-hero-inner">
    <div class="eyebrow"><i></i> دانستنی‌های علمی تغذیه</div>
    <h1>مجله تغذیه و <em>مطالب آموزشی</em></h1>
    <p class="intro">مقالات علمی، کاربردی و به زبان ساده درباره تغذیه سالم، شاخص‌های بدنی و انتخاب‌های هوشمندانه برای سبک زندگی بهتر.</p>
</div></section>
<section class="wrap section">
    <div class="blog-grid">
    <?php foreach ($posts as [$id, $title, $img, $tag, $readTime, $excerpt]): ?>
        <article class="blog-card">
            <a class="blog-thumb" href="/article.php?id=<?= $id ?>">
                <img src="/assets/<?= esc($img) ?>" alt="<?= esc($title) ?>" loading="lazy">
            </a>
            <div class="blog-copy">
                <div class="blog-meta">
                    <span class="blog-tag"><?= esc($tag) ?></span>
                    <small><?= esc($readTime) ?></small>
                </div>
                <h2><a href="/article.php?id=<?= $id ?>"><?= esc($title) ?></a></h2>
                <p><?= esc($excerpt) ?></p>
                <a class="text-link" href="/article.php?id=<?= $id ?>"><?= zee_icon('book', 17) ?><span>مطالعه کامل مطلب</span></a>
            </div>
        </article>
    <?php endforeach ?>
    </div>
</section>
<section class="section contact"><div class="wrap about-cta">
    <div>
        <div class="eyebrow"><i></i> همراهی تخصصی</div>
        <h2>سوالی درباره تغذیه و برنامه غذایی خود دارید؟</h2>
        <p>برای دریافت مشاوره فردی و برنامه غذایی متناسب با شرایط خود، وقت مشاوره رزرو کنید.</p>
    </div>
    <div class="about-cta-actions">
        <a class="button" href="/#reservation"><?= zee_icon('calendar', 19) ?><span>رزرو وقت مشاوره</span></a>
        <a class="text-link" href="/plans.php"><?= zee_icon('utensils', 18) ?><span>مشاهده برنامه‌های غذایی</span></a>
    </div>
</div></section>
</main>
<?php render_footer(); ?>
</body></html>
