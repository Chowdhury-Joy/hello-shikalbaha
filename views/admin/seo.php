<?php $title = 'SEO (Google)'; ?>
<div class="grid gap-6 max-w-3xl">
<form method="post" class="grid gap-6">
  <?= csrf_field() ?>
  <div class="card">
    <header><h2>Search Console verification</h2><p>Paste the code Google Search Console (or Bing Webmaster Tools) gives for the "HTML tag" method. You can paste the whole &lt;meta&gt; tag; only the code is kept.</p></header>
    <section class="grid gap-4">
      <div class="grid gap-2"><label class="label" for="google_site_verification">Google verification code</label><input class="input font-mono" id="google_site_verification" name="google_site_verification" value="<?= e(setting('google_site_verification')) ?>"></div>
      <div class="grid gap-2"><label class="label" for="bing_site_verification">Bing verification code</label><input class="input font-mono" id="bing_site_verification" name="bing_site_verification" value="<?= e(setting('bing_site_verification')) ?>"></div>
    </section>
  </div>
  <div class="card">
    <header><h2>Page titles and descriptions</h2><p>What Google shows for each page. Leave a box empty to use the built-in text shown under it. Keep titles under about 60 characters and descriptions under about 155, and use the words people search for, like শিকলবাহা, কর্ণফুলী, চট্টগ্রাম.</p></header>
    <section class="grid gap-6">
      <?php foreach ($pages as $k => $name): $d = $defaults[$k]; ?>
      <div class="grid gap-2 border-b pb-6">
        <p class="font-medium"><?= e($name) ?> <span class="text-xs text-muted-foreground font-mono">/<?= $k === 'index' ? '' : e($k) . '.html' ?><?= empty($d['sitemap']) ? ' · hidden page, not in the sitemap' : '' ?></span></p>
        <label class="label text-xs text-muted-foreground" for="t-<?= e($k) ?>">Title</label>
        <input class="input" id="t-<?= e($k) ?>" name="seo_title_<?= e($k) ?>" maxlength="120" value="<?= e(setting('seo_title_' . $k)) ?>" placeholder="<?= e($d['title']) ?>">
        <label class="label text-xs text-muted-foreground" for="d-<?= e($k) ?>">Description</label>
        <textarea class="textarea" id="d-<?= e($k) ?>" name="seo_desc_<?= e($k) ?>" rows="2" maxlength="300" placeholder="<?= e($d['description']) ?>"><?= e(setting('seo_desc_' . $k)) ?></textarea>
      </div>
      <?php endforeach; ?>
    </section>
  </div>
  <div><button class="btn" type="submit">Save</button></div>
</form>
<div class="card"><header><h2>For Google</h2><p>Sitemap: <a class="hover:underline font-mono" href="/sitemap.xml" target="_blank"><?= e(base_url('sitemap.xml')) ?></a> · Robots: <a class="hover:underline font-mono" href="/robots.txt" target="_blank">/robots.txt</a>. The sitemap updates itself when you add news or change mosques, schools or numbers.</p></header></div>
</div>
