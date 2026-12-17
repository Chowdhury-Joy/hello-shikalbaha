<section class="hd s"><div class="wrap">
<p class="kick">মানুষ</p>
<h1 class="dp t-hero">শুনুন আমাদের গল্প</h1>
<p class="lead lead-640">যাঁদের জীবনে শিকলবাহা বেঁচে আছে। তাঁদের ছবি ও কথা এখানে বসবে।</p>
<div class="pgrid">
<?php foreach (people_list() as $n => $pp): ?>
<div class="pc"><div class="pt k<?= ($n % 6) + 1 ?>"><?php if (!empty($pp['photo'])): ?><img src="/media/person/<?= e($pp['photo']) ?>" alt="<?= e($pp['name']) ?>" loading="lazy"><?php else: ?>[ছবি]<?php endif; ?></div><div class="pb"><h3 class="dp"><?= e($pp['name']) ?></h3><p><?= nl2br(e($pp['summary'])) ?></p></div></div>
<?php endforeach; ?>
</div>
</div></section>

<section class="page s sec-navy"><div class="wrap sec">
<h2 class="dp h2">গল্প কীভাবে প্রকাশ হয়</h2>
<div class="step"><div class="no dp c-gold">১</div><div><h3 class="dp">আপনি পাঠান</h3><p class="c-ice">একটি ছবি, কয়েক লাইন লেখা বা ফোনে বলা কথা। যেভাবে সুবিধা।</p></div></div>
<div class="step"><div class="no dp c-gold">২</div><div><h3 class="dp">আমরা যাচাই করি</h3><p class="c-ice">নাম, সাল আর ঘটনা মিলিয়ে দেখি। দরকার হলে আপনাকে ফোন করি।</p></div></div>
<div class="step"><div class="no dp c-gold">৩</div><div><h3 class="dp">অনুমতি নিয়ে ছাপি</h3><p class="c-ice">যাঁর গল্প, তাঁর সম্মতি ছাড়া কোনো ছবি বা কথা প্রকাশ হবে না।</p></div></div>
<div class="row row-start"><a class="pbtn btn-gold" href="/contact.html">আপনার গল্প পাঠান</a></div>
</div></section>
