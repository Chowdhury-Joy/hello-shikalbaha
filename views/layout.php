<?php
/** @var string $page @var array $meta @var string $content @var string $pre */
$nav = ['about' => 'পরিচিতি', 'gallery' => 'দেখুন', 'mosques' => 'মসজিদ', 'schools' => 'বিদ্যালয়', 'problems' => 'সমস্যা', 'alert' => 'সতর্কতা', 'contact' => 'যোগাযোগ'];
// Extra pages: in the phone menu and the footer (the wide menu has no room for more).
$more = ['services' => 'ইউনিয়ন সেবা', 'numbers' => 'জরুরি নম্বর', 'news' => 'খবর'];
$canonical = seo_canonical($page, $meta);
$ogImage = !empty($meta['image']) ? base_url($meta['image']) : base_url('img/field-1600.jpg');
$ogAlt = $meta['image_alt'] ?? 'শিকলবাহা, কর্ণফুলী, চট্টগ্রাম';
$navPage = $meta['nav'] ?? $page;
$c = contact_lines();
$assetV = '20261221a';
?><!doctype html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<?php if (!empty($meta['noindex'])): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<meta property="og:type" content="<?= !empty($meta['article']) ? 'article' : 'website' ?>">
<meta property="og:locale" content="bn_BD">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<?php if (empty($meta['image_size_unknown'])): ?>
<meta property="og:image:width" content="1600">
<meta property="og:image:height" content="900">
<?php endif; ?>
<meta property="og:image:alt" content="<?= e($ogAlt) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:site_name" content="হ্যালো শিকলবাহা">
<?php if (!empty($meta['article'])): ?>
<meta property="article:published_time" content="<?= e($meta['article']['published']) ?>">
<meta property="article:modified_time" content="<?= e($meta['article']['modified']) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($meta['title']) ?>">
<meta name="twitter:description" content="<?= e($meta['description']) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (($gsv = setting('google_site_verification')) !== ''): ?>
<meta name="google-site-verification" content="<?= e($gsv) ?>">
<?php endif; ?>
<?php if (($bsv = setting('bing_site_verification')) !== ''): ?>
<meta name="msvalidate.01" content="<?= e($bsv) ?>">
<?php endif; ?>
<?= seo_jsonld($page, $meta, ['article' => $article ?? null]) ?>

<?php endif; ?>
<meta name="theme-color" content="#0B2A57">
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="apple-touch-icon" href="/logo.png">
<link rel="preload" href="/fonts/LiShadhinata2-Regular.ttf" as="font" type="font/ttf" crossorigin>
<link rel="stylesheet" href="/styles.css?v=<?= $assetV ?>">
</head>
<body>
<?= $pre ?>
<header class="nav"><div class="wrap"><div class="navin">
<a class="wm" href="/" aria-label="হ্যালো শিকলবাহা"><small>হ্যালো</small><b class="dp">শিকলবাহা</b></a>
<nav class="nl"><?php foreach ($nav as $k => $label): ?><a href="/<?= $k ?>.html"<?= $k === $navPage ? ' class="cur"' : '' ?>><?= $label ?></a><?php endforeach; ?></nav>
<div class="act">
<details class="mn"><summary>মেনু</summary><div class="mnp"><?php foreach ($nav + $more as $k => $label): ?><a href="/<?= $k ?>.html"><?= $label ?></a><?php endforeach; ?></div></details>
</div>
</div></div></header>
<main>
<?= $content ?>
</main>
<?php if (($meta['footer'] ?? true) !== false): ?>
<footer class="page pf2"><div class="wrap">
<div class="fcols">
<div><a class="wm wm-f" href="/" aria-label="হ্যালো শিকলবাহা"><small>হ্যালো</small><b class="dp">শিকলবাহা</b></a></div>
<div><h3 class="dp">যোগাযোগ</h3><p><?= $c['email'] ?></p><p><?= $c['phone'] ?></p><p><?= $c['facebook'] ?></p></div>
<div><h3 class="dp">দ্রুত যান</h3><p><a href="/about.html">পরিচিতি</a></p><p><a href="/gallery.html">দেখুন</a></p><p><a href="/mosques.html">মসজিদ</a></p><p><a href="/schools.html">বিদ্যালয়</a></p><p><a href="/problems.html">সমস্যা জানান</a></p><p><a href="/alert.html">হারানো শিশু সতর্কতা</a></p><p><a href="/services.html">ইউনিয়ন পরিষদের সেবা</a></p><p><a href="/numbers.html">জরুরি ফোন নম্বর</a></p><p><a href="/news.html">খবর ও ঘোষণা</a></p></div>
<div><h3 class="dp">ঠিকানা</h3><p>শিকলবাহা ইউনিয়ন<br>কর্ণফুলী উপজেলা, চট্টগ্রাম</p></div>
</div>
<p class="fnote">এটি একটি স্বাধীন কমিউনিটি ওয়েবসাইট। এটি কোনো সরকারি বা ইউনিয়ন পরিষদের ওয়েবসাইট নয় এবং কোনো দল বা ব্যক্তির পক্ষে নয়।</p>
</div></footer>
<?php endif; ?>
<script>window.HS_CONFIG = <?= json_encode(public_js_config(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="/site.js?v=<?= $assetV ?>" defer></script>
</body>
</html>
