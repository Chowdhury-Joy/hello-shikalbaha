<?php if (!empty($article)): $n = $article; ?>
<article class="hd"><div class="wrap art">
<p class="kick"><a href="/news.html">খবর</a> · <time datetime="<?= e(date('Y-m-d', strtotime((string) $n['published_at']) ?: time())) ?>"><?= e(bn_date($n['published_at'])) ?></time></p>
<h1 class="dp t-art"><?= e($n['title']) ?></h1>
<?php if (!empty($n['summary'])): ?><p class="lead lead-640"><?= e($n['summary']) ?></p><?php endif; ?>
<?php if (!empty($n['photo'])): ?><figure class="art-fig"><img class="pic" src="/media/news/<?= e($n['photo']) ?>" alt="<?= e($n['photo_alt'] ?: $n['title']) ?>"><?php if (!empty($n['photo_alt'])): ?><figcaption class="cap"><?= e($n['photo_alt']) ?></figcaption><?php endif; ?></figure><?php endif; ?>
<div class="art-body"><?= text_paragraphs($n['body']) ?></div>
<p class="cap mt-fluid-44">তথ্যে ভুল থাকলে বা আপনার এলাকার খবর জানাতে <a class="ul" href="/contact.html">আমাদের লিখুন</a>। <a class="ul" href="/news.html">সব খবর</a></p>
</div></article>
<?php else: $items = news_list(30); ?>
<section class="hd"><div class="wrap">
<p class="kick">খবর</p>
<h1 class="dp t-hero">শিকলবাহার খবর</h1>
<p class="lead lead-640">শিকলবাহা ইউনিয়ন ও কর্ণফুলী এলাকার স্থানীয় খবর, নোটিশ আর কমিউনিটি ঘোষণা।</p>
<p class="cap">এলাকার কোনো খবর, অনুষ্ঠান বা নোটিশ জানাতে <a class="ul" href="/contact.html">আমাদের লিখুন</a>।</p>
</div></section>

<section class="page sec-sand ward" id="news"><div class="wrap sec">
<h2 class="dp h2">সাম্প্রতিক</h2>
<?php if ($items): ?>
<div class="cards">
<?php foreach ($items as $it): ?>
<a class="hc news-card" href="<?= e(news_path($it)) ?>"><?php if (!empty($it['photo'])): ?><img src="/media/news/<?= e($it['photo']) ?>" alt="" loading="lazy"><?php endif; ?><div class="lbl"><?= e(bn_date($it['published_at'])) ?></div><h3 class="dp t-h3 mt-6"><?= e($it['title']) ?></h3><?php if (!empty($it['summary'])): ?><p class="mq-r c-soft"><?= e($it['summary']) ?></p><?php endif; ?></a>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="hc hc-flush"><p>শিগগিরই খবর যোগ হবে।</p></div>
<?php endif; ?>
</div></section>
<?php endif; ?>
