<?php
$office = [
    'address' => setting('up_office_address'),
    'phone' => setting('up_office_phone'),
    'hours' => setting('up_office_hours'),
];
$services = [
    ['জন্ম ও মৃত্যু নিবন্ধন', 'নতুন নিবন্ধন, সংশোধন ও সনদের কপি। ইউনিয়ন পরিষদ কার্যালয়ে বা ইউনিয়ন ডিজিটাল সেন্টারে যোগাযোগ করুন।'],
    ['নাগরিকত্ব সনদ', 'ইউনিয়নের স্থায়ী বাসিন্দা হিসেবে প্রত্যয়নপত্র। জাতীয় পরিচয়পত্রের কপি সাথে রাখুন।'],
    ['ওয়ারিশ সনদ', 'মৃত ব্যক্তির উত্তরাধিকারীদের তালিকা সহ সনদ, জমি ও ব্যাংকের কাজে লাগে।'],
    ['চারিত্রিক ও অন্যান্য প্রত্যয়নপত্র', 'চাকরি, ভর্তি বা অন্য কাজের জন্য চেয়ারম্যানের প্রত্যয়ন।'],
    ['ট্রেড লাইসেন্স', 'ইউনিয়নের ভেতরে দোকান বা ব্যবসার জন্য লাইসেন্স ও নবায়ন।'],
    ['বসতবাড়ির কর (হোল্ডিং ট্যাক্স)', 'বাড়ির বার্ষিক কর জমা ও রসিদ।'],
    ['সামাজিক নিরাপত্তা ভাতা', 'বয়স্ক, বিধবা ও প্রতিবন্ধী ভাতাসহ সরকারি সহায়তার তালিকায় নাম তোলার আবেদন।'],
    ['গ্রাম আদালত', 'ছোটখাটো দেওয়ানি ও ফৌজদারি বিরোধ স্থানীয়ভাবে মীমাংসা।'],
    ['ইউনিয়ন ডিজিটাল সেন্টার', 'অনলাইন আবেদন, ফরম পূরণ, ছবি তোলা, প্রিন্ট ও কম্পোজসহ বিভিন্ন ডিজিটাল সেবা।'],
];
?>
<section class="hd"><div class="wrap">
<p class="kick">ইউনিয়ন সেবা</p>
<h1 class="dp t-hero">ইউনিয়ন পরিষদের সেবা</h1>
<p class="lead lead-640">৩নং শিকলবাহা ইউনিয়ন পরিষদ থেকে সাধারণত যেসব সেবা পাওয়া যায়, এক নজরে। ফি, কাগজপত্র ও সময় জানতে আগে পরিষদ কার্যালয়ে ফোন করে নিন।</p>
<p class="cap">এটি ইউনিয়ন পরিষদের ওয়েবসাইট নয়। তথ্য ভুল বা পুরোনো মনে হলে <a class="ul" href="/contact.html">আমাদের জানান</a>।</p>
</div></section>

<section class="page sec-sand ward" id="office"><div class="wrap sec">
<h2 class="dp h2">পরিষদ কার্যালয়</h2>
<div class="cards">
<div class="hc"><div class="lbl">ঠিকানা</div><p class="mt-8"><?= $office['address'] !== '' ? e($office['address']) : '৩নং শিকলবাহা ইউনিয়ন পরিষদ, কর্ণফুলী, চট্টগ্রাম [বিস্তারিত ঠিকানা যোগ হবে]' ?></p></div>
<div class="hc"><div class="lbl">ফোন</div><p class="mt-8"><?php if ($office['phone'] !== ''): ?><a class="mq-tel" href="tel:<?= e(tel_href($office['phone'])) ?>"><?= e(number_display($office['phone'])) ?></a><?php else: ?>[ফোন নম্বর যোগ হবে]<?php endif; ?></p></div>
<div class="hc"><div class="lbl">খোলা থাকে</div><p class="mt-8"><?= $office['hours'] !== '' ? e($office['hours']) : '[অফিস সময় যোগ হবে]' ?></p></div>
</div>
</div></section>

<section class="page sec-cream ward" id="services"><div class="wrap sec">
<h2 class="dp h2">যেসব সেবা পাবেন</h2>
<div class="cards">
<?php foreach ($services as [$name, $text]): ?>
<div class="hc"><h3 class="dp t-h3"><?= e($name) ?></h3><p class="mq-r"><?= e($text) ?></p></div>
<?php endforeach; ?>
</div>
<div class="hc hc-flush"><div class="lbl">যাওয়ার আগে</div><p class="mt-8 lh-loose">জাতীয় পরিচয়পত্র বা জন্ম নিবন্ধনের কপি, পাসপোর্ট সাইজের ছবি আর আগের কোনো সনদ থাকলে সাথে নিন। জরুরি দরকারে <a class="ul" href="/numbers.html">জরুরি ফোন নম্বর</a> দেখুন।</p></div>
</div></section>
