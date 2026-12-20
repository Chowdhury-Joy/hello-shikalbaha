<?php
declare(strict_types=1);

/**
 * Public pages. Key = URL name (/about.html or /about), view = views/pages/{key}.php.
 * 'sitemap': a date (YYYY-MM-DD) for hand-written pages, or a table name whose newest
 * updated_at is used as the date, or null to leave the page out of the sitemap.
 * 'name' is the short name used in breadcrumbs. Title and description can be
 * overridden from the admin (SEO page).
 */
function site_pages(): array
{
    return [
        'index' => ['title' => 'হ্যালো শিকলবাহা | শিকলবাহা ইউনিয়ন, কর্ণফুলী, চট্টগ্রাম', 'description' => 'শিকলবাহা ইউনিয়নের (Shikalbaha, Karnaphuli) কমিউনিটি ওয়েবসাইট: মসজিদ ও বিদ্যালয়ের তালিকা, জরুরি নম্বর, ইউনিয়ন পরিষদের সেবা, খবর, ছবি ও ইতিহাস।', 'image' => 'img/field-1600.jpg', 'sitemap' => '2026-12-21', 'name' => 'হোম'],
        'about' => ['title' => 'শিকলবাহা ইউনিয়ন পরিচিতি: জনসংখ্যা, ওয়ার্ড, আয়তন | হ্যালো শিকলবাহা', 'description' => 'চট্টগ্রাম জেলার কর্ণফুলী উপজেলার ৩নং শিকলবাহা ইউনিয়নের অবস্থান, জনসংখ্যা, ওয়ার্ড, গ্রাম, শিক্ষাপ্রতিষ্ঠান ও মৌলিক তথ্য।', 'image' => 'img/union-1600.jpg', 'sitemap' => '2026-12-08', 'name' => 'পরিচিতি'],
        'gallery' => ['title' => 'শিকলবাহার ছবি ও ড্রোন ভিডিও | হ্যালো শিকলবাহা', 'description' => 'ড্রোন ও ক্যামেরার চোখে শিকলবাহার কর্ণফুলী নদী, সেতু, মাঠ, বাজার, বিদ্যালয় ও পরিচিত স্থানের ছবি ও ভিডিও।', 'image' => 'img/river-boat-1600.jpg', 'sitemap' => '2026-12-08', 'name' => 'ছবি ও ভিডিও'],
        'mosques' => ['title' => 'শিকলবাহা ইউনিয়নের মসজিদ তালিকা, খতিব ও ইমামের নম্বর | হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ইউনিয়নের (কর্ণফুলী, চট্টগ্রাম) ওয়ার্ডভিত্তিক মসজিদের তালিকা, খতিব ও ইমামের নাম এবং যোগাযোগের নম্বর।', 'image' => 'img/mosque-1600.jpg', 'sitemap' => 'mosques', 'name' => 'মসজিদ'],
        'schools' => ['title' => 'শিকলবাহার উচ্চ বিদ্যালয় তালিকা ও EIIN নম্বর | হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ইউনিয়নের (কর্ণফুলী, চট্টগ্রাম) মাধ্যমিক ও নিম্ন মাধ্যমিক বিদ্যালয়ের তালিকা, EIIN নম্বর ও অবস্থান।', 'image' => 'img/school-1600.jpg', 'sitemap' => 'schools', 'name' => 'বিদ্যালয়'],
        'services' => ['title' => 'শিকলবাহা ইউনিয়ন পরিষদের সেবা: জন্ম নিবন্ধন, সনদ, ট্রেড লাইসেন্স | হ্যালো শিকলবাহা', 'description' => '৩নং শিকলবাহা ইউনিয়ন পরিষদ থেকে কোন কোন সেবা পাওয়া যায়: জন্ম ও মৃত্যু নিবন্ধন, নাগরিকত্ব ও ওয়ারিশ সনদ, ট্রেড লাইসেন্স, ভাতা, গ্রাম আদালত ও ডিজিটাল সেন্টার।', 'image' => 'img/union-1600.jpg', 'sitemap' => '2026-12-21', 'name' => 'ইউনিয়ন সেবা'],
        'numbers' => ['title' => 'জরুরি ফোন নম্বর: শিকলবাহা ও কর্ণফুলী | হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ও কর্ণফুলী এলাকার জন্য জরুরি ও দরকারি ফোন নম্বর: ৯৯৯, ফায়ার সার্ভিস, নারী ও শিশু সহায়তা, স্বাস্থ্য বাতায়ন এবং স্থানীয় নম্বর।', 'image' => 'img/crossing-1600.jpg', 'sitemap' => 'phone_numbers', 'name' => 'জরুরি নম্বর'],
        'news' => ['title' => 'শিকলবাহার খবর ও ঘোষণা | হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ইউনিয়ন ও কর্ণফুলী এলাকার স্থানীয় খবর, নোটিশ ও কমিউনিটি ঘোষণা।', 'image' => 'img/bazaar-street-1600.jpg', 'sitemap' => 'news', 'name' => 'খবর'],
        'people' => ['title' => 'মানুষ — হ্যালো শিকলবাহা', 'description' => 'শিকলবাহার মুক্তিযোদ্ধা, প্রবীণ বাসিন্দা, শিক্ষক ও শ্রমজীবী মানুষের জীবন ও স্মৃতির গল্প।', 'image' => 'img/path-man-1600.jpg', 'sitemap' => null, 'name' => 'মানুষ'],
        'history' => ['title' => 'ইতিহাস — হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা ইউনিয়ন, কর্ণফুলী থানা ও উপজেলা গঠন এবং স্থানীয় উন্নয়নের গুরুত্বপূর্ণ সময়রেখা।', 'image' => 'img/shaheed-minar-1600.jpg', 'sitemap' => null, 'name' => 'ইতিহাস'],
        'problems' => ['title' => 'শিকলবাহার এলাকার সমস্যা জানান | হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা এলাকার রাস্তা, ড্রেন, বাতি বা অন্য সমস্যা ছবি সহ জানান। সমাধান হলে আগে ও পরের ছবি দেখা যাবে।', 'image' => 'img/river-crossing-1600.jpg', 'sitemap' => 'problems', 'name' => 'সমস্যা জানান'],
        'alert' => ['title' => 'হারানো শিশু সতর্কতা, শিকলবাহা | হ্যালো শিকলবাহা', 'description' => 'শিকলবাহা এলাকায় কোনো শিশু হারিয়ে গেলে দ্রুত স্থানীয় মানুষের কাছে খবর পৌঁছানোর কমিউনিটি সতর্কতা উদ্যোগ।', 'image' => 'img/field-1600.jpg', 'sitemap' => '2026-12-08', 'name' => 'হারানো শিশু সতর্কতা'],
        'contact' => ['title' => 'যোগাযোগ | হ্যালো শিকলবাহা', 'description' => 'হ্যালো শিকলবাহা কমিউনিটি ওয়েবসাইটে আপনার স্মৃতি, পুরোনো ছবি, এলাকার তথ্য বা কোনো ভুলের সংশোধন পাঠান।', 'image' => 'img/river-crossing-1600.jpg', 'sitemap' => '2026-12-17', 'name' => 'যোগাযোগ'],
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

function render_page(string $key, array $vars = []): string
{
    $pages = site_pages();
    $meta = seo_meta($key, $pages[$key] ?? $pages['404']);
    if (isset($vars['meta'])) {
        $meta = array_merge($meta, $vars['meta']);
    }
    $content = view('pages/' . $key, ['page' => $key] + $vars);
    $pre = is_file(HS_ROOT . '/views/pages/_pre_' . $key . '.php') ? view('pages/_pre_' . $key) : '';
    return view('layout', ['page' => $key, 'meta' => $meta, 'content' => $content, 'pre' => $pre, 'article' => $vars['article'] ?? null]);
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

/** Newest change date (YYYY-MM-DD) of a table, for the sitemap. Null if unknown. */
function table_lastmod(string $table): ?string
{
    try {
        $v = match ($table) {
            'mosques' => q_val('SELECT MAX(updated_at) FROM mosques WHERE is_active = 1'),
            'schools' => q_val('SELECT MAX(updated_at) FROM schools WHERE is_active = 1'),
            'phone_numbers' => q_val('SELECT MAX(updated_at) FROM phone_numbers WHERE is_active = 1'),
            'news' => q_val('SELECT MAX(GREATEST(published_at, updated_at)) FROM news WHERE is_published = 1 AND published_at <= NOW()'),
            'problems' => q_val("SELECT MAX(updated_at) FROM problems WHERE is_public = 1 AND status = 'fixed'"),
            default => null,
        };
    } catch (Throwable $e) {
        error_log('table_lastmod: ' . $e->getMessage());
        return null;
    }
    $t = $v ? strtotime((string) $v) : false;
    return $t && $t > 86400 ? date('Y-m-d', $t) : null;
}

function sitemap_xml(): string
{
    $x = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach (site_pages() as $k => $p) {
        if (empty($p['sitemap'])) {
            continue;
        }
        $loc = $k === 'index' ? base_url('/') : base_url($k . '.html');
        $mod = preg_match('/^\d{4}-\d{2}-\d{2}$/', $p['sitemap']) ? $p['sitemap'] : table_lastmod($p['sitemap']);
        $x .= '  <url><loc>' . e($loc) . '</loc>' . ($mod ? '<lastmod>' . e($mod) . '</lastmod>' : '') . "</url>\n";
    }
    foreach (news_list(500) as $n) {
        $mod = date('Y-m-d', strtotime((string) max($n['published_at'], $n['updated_at'])) ?: time());
        $x .= '  <url><loc>' . e(base_url(news_path($n))) . '</loc><lastmod>' . e($mod) . "</lastmod></url>\n";
    }
    return $x . "</urlset>\n";
}

function robots_txt(): string
{
    return "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: " . base_url('sitemap.xml') . "\n";
}
