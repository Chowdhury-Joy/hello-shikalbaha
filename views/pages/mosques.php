<?php
$wards = mosques_by_ward();
$total = array_sum(array_map('count', $wards));
$i = 0;
?>
<section class="hd"><div class="wrap">
<p class="kick">মসজিদ</p>
<h1 class="dp t-hero">শিকলবাহার মসজিদ</h1>
<p class="lead lead-640">ওয়ার্ড অনুযায়ী শিকলবাহা ইউনিয়নের <?= bn($total) ?>টি মসজিদ, খতিব ও ইমামের নাম আর যোগাযোগের নম্বর।</p>
<nav class="wchips" aria-label="ওয়ার্ড"><?php foreach ($wards as $w => $list): ?><a href="#ward-<?= $w ?>"><?= bn($w) ?>নং ওয়ার্ড</a><?php endforeach; ?></nav>
<p class="cap">বাকি ওয়ার্ডগুলোর তালিকা পেলেই যোগ হবে। কোনো নাম বা নম্বর ভুল থাকলে বা কোনো মসজিদ বাদ পড়লে <a class="ul" href="/contact.html">আমাদের জানান</a>।</p>
</div></section>

<?php foreach ($wards as $w => $list): ?>
<section class="page <?= ($i++ % 2) ? 'sec-cream' : 'sec-sand' ?> ward" id="ward-<?= $w ?>"><div class="wrap sec">
<h2 class="dp h2"><?= bn($w) ?>নং ওয়ার্ড</h2>
<p class="lbl"><?= bn(count($list)) ?>টি মসজিদ</p>
<div class="cards">
<?php foreach ($list as $m): ?>
<div class="hc"><h3 class="dp t-h3"><?= e($m['name']) ?></h3><?php foreach ($m['contacts'] as $c): ?><p class="mq-r"><span class="lbl"><?= e($c['role']) ?></span><br><?= e($c['name']) ?><?php if (!empty($c['phone'])): ?><br><a class="mq-tel" href="tel:<?= e(phone_tel($c['phone'])) ?>"><?= e(phone_display($c['phone'])) ?></a><?php if (!empty($c['phone_note'])): ?> <span class="lbl"><?= e($c['phone_note']) ?></span><?php endif; ?><?php endif; ?></p><?php endforeach; ?></div>
<?php endforeach; ?>
</div>
</div></section>
<?php endforeach; ?>
