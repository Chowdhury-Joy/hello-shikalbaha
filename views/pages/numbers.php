<?php $groups = phone_numbers_grouped(); ?>
<section class="hd"><div class="wrap">
<p class="kick">জরুরি নম্বর</p>
<h1 class="dp t-hero">জরুরি ফোন নম্বর</h1>
<p class="lead lead-640">শিকলবাহা ও কর্ণফুলী এলাকা থেকে বিপদে বা দরকারে যে নম্বরে ফোন করবেন। নম্বরে চাপ দিলেই ফোন যাবে।</p>
<nav class="wchips" aria-label="নম্বরের ধরন"><a href="#local">স্থানীয় নম্বর</a><a href="#national">জাতীয় হেল্পলাইন</a></nav>
<p class="cap">জীবন বা সম্পদ ঝুঁকিতে থাকলে প্রথমে <a class="ul" href="tel:999">৯৯৯</a> নম্বরে ফোন করুন। কোনো নম্বর ভুল বা বন্ধ পেলে <a class="ul" href="/contact.html">আমাদের জানান</a>।</p>
</div></section>

<section class="page sec-sand ward" id="local"><div class="wrap sec">
<h2 class="dp h2">স্থানীয় নম্বর</h2>
<p class="lbl">শিকলবাহা ও কর্ণফুলী উপজেলা</p>
<?php if ($groups['local']): ?>
<div class="cards">
<?php foreach ($groups['local'] as $r): ?>
<div class="hc"><h3 class="dp t-h3"><?= e($r['name']) ?></h3><p class="mq-r"><a class="mq-tel" href="tel:<?= e(tel_href($r['number'])) ?>"><?= e(number_display($r['number'])) ?></a><?php if (!empty($r['note'])): ?><br><span class="lbl"><?= e($r['note']) ?></span><?php endif; ?></p></div>
<?php endforeach; ?>
</div>
<?php else: ?>
<div class="hc hc-flush"><p>[থানা, উপজেলা স্বাস্থ্য কমপ্লেক্স, ইউনিয়ন পরিষদ ও বিদ্যুৎ অফিসের যাচাই করা নম্বর যোগ হবে]</p><p class="mq-r">আপনার কাছে সঠিক নম্বর থাকলে <a class="ul" href="/contact.html">পাঠিয়ে দিন</a>।</p></div>
<?php endif; ?>
</div></section>

<section class="page sec-cream ward" id="national"><div class="wrap sec">
<h2 class="dp h2">জাতীয় হেল্পলাইন</h2>
<p class="lbl">সারা দেশ থেকে যেকোনো মোবাইলে</p>
<div class="cards">
<?php foreach ($groups['national'] as $r): ?>
<div class="hc"><h3 class="dp t-h3"><?= e($r['name']) ?></h3><p class="mq-r"><a class="mq-tel" href="tel:<?= e(tel_href($r['number'])) ?>"><?= e(number_display($r['number'])) ?></a><?php if (!empty($r['note'])): ?><br><span class="lbl"><?= e($r['note']) ?></span><?php endif; ?></p></div>
<?php endforeach; ?>
</div>
</div></section>
