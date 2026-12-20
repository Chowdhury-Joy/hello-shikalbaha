<?php $schools = schools_list(); ?>
<section class="hd"><div class="wrap">
<p class="kick">বিদ্যালয়</p>
<h1 class="dp t-hero">শিকলবাহার উচ্চ বিদ্যালয়</h1>
<p class="lead lead-640">শিকলবাহা ইউনিয়নের মোট <?= bn(count($schools)) ?>টি মাধ্যমিক ও নিম্ন মাধ্যমিক বিদ্যালয়, EIIN নম্বর ও অবস্থানসহ।</p>
<p class="cap">কোনো তথ্য ভুল থাকলে বা কোনো বিদ্যালয় বাদ পড়লে <a class="ul" href="/contact.html">আমাদের জানান</a>।</p>
</div></section>

<section class="page sec-sand ward" id="schools"><div class="wrap sec">
<h2 class="dp h2">উচ্চ বিদ্যালয়</h2>
<p class="lbl"><?= bn(count($schools)) ?>টি বিদ্যালয়</p>
<div class="cards">
<?php foreach ($schools as $s): ?>
<div class="hc"><h3 class="dp t-h3"><?= e($s['name']) ?></h3><?php if (!empty($s['eiin'])): ?><p class="mq-r"><span class="lbl">EIIN</span><br><?= e(bn($s['eiin'])) ?></p><?php endif; ?><?php if (!empty($s['detail_label'])): ?><p class="mq-r"><span class="lbl"><?= e($s['detail_label']) ?></span><br><?= e($s['detail_value']) ?></p><?php endif; ?></div>
<?php endforeach; ?>
</div>
</div></section>
