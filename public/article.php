<?php
require __DIR__.'/../bootstrap.php';
require __DIR__.'/../layout.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$rawManifest = ltrim((string)file_get_contents(__DIR__.'/../content/manifest.json'), "\xEF\xBB\xBF");
$manifest = json_decode($rawManifest, true);
$page = null;
foreach ($manifest['pages'] ?? [] as $entry) {
    if ((int)$entry['id'] === $id && in_array($id, [3,4,5], true)) $page = $entry;
}
if (!$page) { http_response_code(404); exit('مطلب یافت نشد'); }
$html = file_get_contents(__DIR__.'/../content/'.sprintf('%04d', $id).'.html');
$dom = new DOMDocument();
@$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
$xpath = new DOMXPath($dom);
$content = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " entry-content ")]')->item(0);
$body = [];
if ($content) {
    foreach ($xpath->query('.//p | .//h2 | .//h3 | .//h4 | .//li', $content) as $node) {
        $text = trim($node->textContent);
        if ($text !== '') $body[] = $text;
    }
}
?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= esc($page['title']) ?></title><link rel="icon" href="/assets/image-0002.png"><link rel="stylesheet" href="/css/site.css?v=<?= ASSET_VER ?>"><script src="/js/site.js?v=<?= ASSET_VER ?>" defer></script><link rel="stylesheet" href="/css/brand.css?v=<?= ASSET_VER ?>"></head>
<body>
<?php render_header('blog'); ?>
<main class="wrap section"><a class="text-link" href="/blog.php"><?= zee_icon('book', 18) ?><span>بازگشت به مجله تغذیه</span></a><h1><?= esc($page['title']) ?></h1><div class="article-body"><?php foreach ($body as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach ?></div></main>
<?php render_footer(); ?>
</body></html>
