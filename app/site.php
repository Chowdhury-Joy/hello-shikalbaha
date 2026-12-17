<?php
declare(strict_types=1);

/**
 * Public pages. Key = URL name (/about.html or /about), view = views/pages/{key}.php.
 * 'nav' is the menu item marked as current.
 */
function site_pages(): array
{
    return [
        'index' => ['title' => 'শিকলবাহা হোমপেজ — হ্যালো শিকলবাহা', 'description' => 'কর্ণফুলীর তীরে চট্টগ্রামের শিকলবাহা ইউনিয়নের মানুষ, নদী, ইতিহাস, ছবি ও কমিউনিটি সতর্কতা।', 'image' => 'img/field-1600.jpg', 'sitemap' => '2026-12-17'],
        'about' => ['title' => 'পরিচিতি — হ্যালো শিকলবাহা', 'description' => 'চট্টগ্রাম জেলার কর্ণফুলী উপজেলার ৩নং শিকলবাহা ইউনিয়নের ভৌগোলিক অবস্থান, জনসংখ্যা ও মৌলিক তথ্য।', 'image' => 'img/union-1600.jpg', 'sitemap' => '2026-12-08'],
        'gallery' => ['title' => 'দেখুন — হ্যালো শিকলবাহা', 'description' => 'ড্রোন ও ক্যামেরার চোখে শিকলবাহার নদী, সেতু, মাঠ, বিদ্যালয় ও পরিচিত স্থানের ছবি ও ভিডিও।', 'image' => 'img/river-boat-1600.jpg', 'sitemap' => '2026-12-08'],
        'mosques' => ['title' => 'মসজিদ — হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ইউনিয়নের ওয়ার্ডভিত্তিক মসজিদের তালিকা, খতিব ও ইমামের নাম এবং যোগাযোগের নম্বর।', 'image' => 'img/path-man-1600.jpg', 'sitemap' => '2026-12-17'],
        'schools' => ['title' => 'উচ্চ বিদ্যালয় — হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ইউনিয়নের মাধ্যমিক ও নিম্ন মাধ্যমিক বিদ্যালয়ের তালিকা, EIIN নম্বর ও অবস্থান।', 'image' => 'img/path-man-1600.jpg', 'sitemap' => '2026-12-17'],
        'people' => ['title' => 'মানুষ — হ্যালো শিকলবাহা', 'description' => 'শিকলবাহার মুক্তিযোদ্ধা, প্রবীণ বাসিন্দা, শিক্ষক ও শ্রমজীবী মানুষের জীবন ও স্মৃতির গল্প।', 'image' => 'img/path-man-1600.jpg', 'sitemap' => null],
        'history' => ['title' => 'ইতিহাস — হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ইউনিয়ন, কর্ণফুলী থানা ও উপজেলা গঠন এবং স্থানীয় উন্নয়নের গুরুত্বপূর্ণ সময়রেখা।', 'image' => 'img/shaheed-minar-1600.jpg', 'sitemap' => null],
        'problems' => ['title' => 'সমস্যা জানান — হ্যালো শিকলবাহা', 'description' => 'এলাকার সমস্যা ছবি সহ জানান। সমাধান হলে আগে ও পরের ছবি দেখা যাবে।', 'image' => 'img/river-crossing-1600.jpg', 'sitemap' => '2026-12-17'],
        'alert' => ['title' => 'হারানো শিশু সতর্কতা — হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা এলাকায় কোনো শিশু হারিয়ে গেলে দ্রুত স্থানীয় মানুষের কাছে খবর পৌঁছানোর কমিউনিটি সতর্কতা উদ্যোগ।', 'image' => 'img/field-1600.jpg', 'sitemap' => '2026-12-08'],
        'contact' => ['title' => 'যোগাযোগ — হ্যালো শিকলবাহা', 'description' => 'হ্যালো শিকলবাহা কমিউনিটি ওয়েবসাইটে আপনার স্মৃতি, পুরোনো ছবি বা এলাকার তথ্য পাঠান।', 'image' => 'img/river-crossing-1600.jpg', 'sitemap' => '2026-12-17'],
        '404' => ['title' => 'পাতা খুঁজে পাওয়া যায়নি — হ্যালো শিকলবাহা', 'description' => 'আপনি যে পাতাটি খুঁজছেন তা পাওয়া যায়নি। হ্যালো শিকলবাহার হোমপেজে ফিরে যান।', 'image' => '', 'sitemap' => null, 'noindex' => true, 'footer' => false],
    ];
}

/** Settings the browser script needs (forms, WhatsApp). */
function public_js_config(): array
{
    return [
        'formEndpoint' => '/api/form',
        'problemsEndpoint' => '/api/problems',
        'whatsappNumber' => preg_replace('/\D/', '', setting('whatsapp_number')),
        'credit' => [
            'label' => setting('credit_label', 'সার্বিক তত্ত্বাবধানে'),
            'name' => setting('credit_name'),
        ],
    ];
}

/** Contact lines for the footer and the contact page; placeholder text when not set yet. */
function contact_lines(): array
{
    $email = setting('contact_email');
    $phone = setting('contact_phone');
    $fb = setting('facebook_url');
    return [
        'email' => $email !== '' ? '<a href="mailto:' . e($email) . '">' . e($email) . '</a>' : '[ইমেইল ঠিকানা]',
        'phone' => ($p = bd_mobile($phone)) ? '<a href="tel:' . e(phone_tel($p)) . '">' . e(phone_display($p)) . '</a>' : ($phone !== '' ? e($phone) : '[ফোন নম্বর]'),
        'facebook' => $fb !== '' ? '<a href="' . e($fb) . '" target="_blank" rel="noopener">ফেসবুক পেজ</a>' : '[ফেসবুক পেজের লিংক]',
    ];
}

function render_page(string $key): string
{
    $pages = site_pages();
    $meta = $pages[$key] ?? $pages['404'];
    $content = view('pages/' . $key, ['page' => $key]);
    $pre = is_file(HS_ROOT . '/views/pages/_pre_' . $key . '.php') ? view('pages/_pre_' . $key) : '';
    return view('layout', ['page' => $key, 'meta' => $meta, 'content' => $content, 'pre' => $pre]);
}

/** Map a request path to a page key, or null. */
function page_key_for(string $path): ?string
{
    if ($path === '/' || $path === '/index.html' || $path === '/index.php') {
        return 'index';
    }
    if (preg_match('#^/([a-z0-9-]+)(?:\.html)?/?$#', $path, $m)) {
        $k = $m[1];
        if ($k !== '404' && isset(site_pages()[$k])) {
            return $k;
        }
    }
    return null;
}

function sitemap_xml(): string
{
    $x = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach (site_pages() as $k => $p) {
        if (empty($p['sitemap'])) {
            continue;
        }
        $loc = $k === 'index' ? base_url('/') : base_url($k . '.html');
        $x .= '  <url><loc>' . e($loc) . '</loc><lastmod>' . e($p['sitemap']) . "</lastmod></url>\n";
    }
    return $x . "</urlset>\n";
}

function robots_txt(): string
{
    return "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: " . base_url('sitemap.xml') . "\n";
}
