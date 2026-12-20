<?php
declare(strict_types=1);

/*
 * Search engine helpers: page titles and descriptions (with admin overrides),
 * and structured data (JSON-LD) that tells Google what the site and each page are.
 */

const SEO_SITE_NAME = 'হ্যালো শিকলবাহা';
// Other names people type for the site and the place. Only used in structured data.
const SEO_ALT_NAMES = ['Hello Shikalbaha', 'Hello Shikolbaha', 'হ্যালো শিকলবাহা'];

/** Page meta with the admin's title and description overrides applied. */
function seo_meta(string $key, array $meta): array
{
    $t = setting('seo_title_' . $key);
    $d = setting('seo_desc_' . $key);
    if ($t !== '') {
        $meta['title'] = $t;
    }
    if ($d !== '') {
        $meta['description'] = $d;
    }
    return $meta;
}

/** Pages whose title and description the admin may change (key => short name). */
function seo_editable_pages(): array
{
    $out = [];
    foreach (site_pages() as $k => $p) {
        if ($k !== '404') {
            $out[$k] = $p['name'] ?? $k;
        }
    }
    return $out;
}

function seo_canonical(string $page, array $meta): string
{
    if (!empty($meta['canonical'])) {
        return base_url($meta['canonical']);
    }
    return $page === 'index' ? base_url('/') : base_url($page . '.html');
}

/** The place the site is about, as schema.org data. */
function seo_place(): array
{
    return [
        '@type' => 'AdministrativeArea',
        '@id' => base_url('/#place'),
        'name' => 'শিকলবাহা ইউনিয়ন',
        'alternateName' => ['Shikalbaha Union', 'Shikolbaha', '৩নং শিকলবাহা ইউনিয়ন'],
        'containedInPlace' => [
            '@type' => 'AdministrativeArea',
            'name' => 'কর্ণফুলী উপজেলা, চট্টগ্রাম',
            'alternateName' => 'Karnaphuli Upazila, Chattogram',
        ],
    ];
}

/** Address for places inside the union (mosques, schools). */
function seo_address(): array
{
    return [
        '@type' => 'PostalAddress',
        'addressLocality' => 'শিকলবাহা',
        'addressRegion' => 'চট্টগ্রাম',
        'postalCode' => '4370',
        'addressCountry' => 'BD',
    ];
}

/**
 * JSON-LD for a page. $extra may carry 'article' (a news row) for news posts.
 * Returns the <script> tag, or '' for pages kept out of search.
 */
function seo_jsonld(string $page, array $meta, array $extra = []): string
{
    if (!empty($meta['noindex'])) {
        return '';
    }
    $home = base_url('/');
    $canonical = seo_canonical($page, $meta);
    $sameAs = array_values(array_filter([setting('facebook_url')]));

    $graph = [];
    $graph[] = [
        '@type' => 'WebSite',
        '@id' => $home . '#website',
        'url' => $home,
        'name' => SEO_SITE_NAME,
        'alternateName' => SEO_ALT_NAMES,
        'inLanguage' => 'bn',
        'publisher' => ['@id' => $home . '#org'],
    ];
    // A community group, not a government office (the footer says so too).
    $org = [
        '@type' => 'Organization',
        '@id' => $home . '#org',
        'name' => SEO_SITE_NAME,
        'alternateName' => SEO_ALT_NAMES,
        'url' => $home,
        'logo' => ['@type' => 'ImageObject', 'url' => base_url('logo.png')],
        'description' => 'শিকলবাহা ইউনিয়নের (কর্ণফুলী, চট্টগ্রাম) স্বাধীন কমিউনিটি ওয়েবসাইট। কোনো সরকারি দপ্তর বা দলের নয়।',
        'areaServed' => ['@id' => $home . '#place'],
    ];
    if ($sameAs) {
        $org['sameAs'] = $sameAs;
    }
    if (($email = setting('contact_email')) !== '') {
        $org['email'] = $email;
    }
    $graph[] = $org;
    $graph[] = seo_place();

    $webPage = [
        '@type' => $page === 'index' ? 'WebPage' : (in_array($page, ['mosques', 'schools', 'numbers', 'news'], true) ? 'CollectionPage' : 'WebPage'),
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => $meta['title'],
        'description' => $meta['description'],
        'inLanguage' => 'bn',
        'isPartOf' => ['@id' => $home . '#website'],
        'about' => ['@id' => $home . '#place'],
    ];
    if (!empty($meta['image'])) {
        $webPage['primaryImageOfPage'] = ['@type' => 'ImageObject', 'url' => base_url($meta['image'])];
    }

    // Breadcrumbs: হোম > page (> post).
    if ($page !== 'index') {
        $pages = site_pages();
        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'হোম', 'item' => $home]];
        $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $pages[$page]['name'] ?? $meta['title'], 'item' => base_url($page . '.html')];
        if (!empty($extra['article'])) {
            $items[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $extra['article']['title'], 'item' => $canonical];
        }
        $graph[] = ['@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb', 'itemListElement' => $items];
        $webPage['breadcrumb'] = ['@id' => $canonical . '#breadcrumb'];
    }

    if ($page === 'mosques') {
        $list = [];
        $pos = 0;
        foreach (mosques_by_ward() as $ward => $mosques) {
            foreach ($mosques as $m) {
                $list[] = ['@type' => 'ListItem', 'position' => ++$pos, 'item' => [
                    '@type' => 'Mosque',
                    'name' => $m['name'],
                    'url' => base_url('mosques.html#ward-' . $ward),
                    'address' => seo_address() + ['streetAddress' => bn($ward) . 'নং ওয়ার্ড, শিকলবাহা ইউনিয়ন'],
                    'containedInPlace' => ['@id' => $home . '#place'],
                ]];
            }
        }
        if ($list) {
            $graph[] = ['@type' => 'ItemList', 'name' => 'শিকলবাহা ইউনিয়নের মসজিদ', 'numberOfItems' => $pos, 'itemListElement' => $list];
        }
    }
    if ($page === 'schools') {
        $list = [];
        foreach (schools_list() as $i => $s) {
            $item = [
                '@type' => 'School',
                'name' => $s['name'],
                'url' => base_url('schools.html'),
                'address' => seo_address(),
                'containedInPlace' => ['@id' => $home . '#place'],
            ];
            if (!empty($s['eiin'])) {
                $item['identifier'] = ['@type' => 'PropertyValue', 'propertyID' => 'EIIN', 'value' => (string) $s['eiin']];
            }
            $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'item' => $item];
        }
        if ($list) {
            $graph[] = ['@type' => 'ItemList', 'name' => 'শিকলবাহা ইউনিয়নের উচ্চ বিদ্যালয়', 'numberOfItems' => count($list), 'itemListElement' => $list];
        }
    }
    if (!empty($extra['article'])) {
        $n = $extra['article'];
        $article = [
            '@type' => 'NewsArticle',
            '@id' => $canonical . '#article',
            'headline' => mb_substr($n['title'], 0, 110),
            'description' => $meta['description'],
            'inLanguage' => 'bn',
            'datePublished' => date('c', strtotime((string) $n['published_at']) ?: time()),
            'dateModified' => date('c', strtotime((string) max($n['published_at'], $n['updated_at'])) ?: time()),
            'mainEntityOfPage' => ['@id' => $canonical . '#webpage'],
            'author' => ['@id' => $home . '#org'],
            'publisher' => ['@id' => $home . '#org'],
            'about' => ['@id' => $home . '#place'],
        ];
        if (!empty($meta['image'])) {
            $article['image'] = [base_url($meta['image'])];
        }
        $graph[] = $article;
        $webPage['@type'] = 'WebPage';
    }
    $graph[] = $webPage;

    $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    return '<script type="application/ld+json">' . $json . '</script>';
}
