<?php
require __DIR__.'/../bootstrap.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$manifest = json_decode(file_get_contents(__DIR__.'/../content/manifest.json'), true);
$page = null;
foreach ($manifest['pages'] as $entry) {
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
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= esc($page['title']) ?></title><link rel="stylesheet" href="/css/site.css"><link rel="stylesheet" href="/css/brand.css"></head>
<body><header><div class="wrap nav"><a class="brand" href="/"><img src="/assets/logo.png" alt="ZeeDiet"></a><a class="button" href="/#reservation">درخواست مشاوره</a></div></header>
<main class="wrap section"><a class="text-link" href="/#articles">بازگشت به مجله ←</a><h1><?= esc($page['title']) ?></h1><div class="article-body"><?php foreach ($body as $paragraph): ?><p><?= esc($paragraph) ?></p><?php endforeach ?></div></main></body></html>
