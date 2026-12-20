<?php
declare(strict_types=1);

/** Active mosques grouped by ward: [ward => [mosque + 'contacts' => [...]]]. */
function mosques_by_ward(bool $activeOnly = true): array
{
    $mosques = q_all('SELECT * FROM mosques' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY ward, sort_order, id');
    if (!$mosques) {
        return [];
    }
    $contacts = [];
    foreach (q_all('SELECT * FROM mosque_contacts ORDER BY mosque_id, sort_order, id') as $c) {
        $contacts[(int) $c['mosque_id']][] = $c;
    }
    $out = [];
    foreach ($mosques as $m) {
        $m['contacts'] = $contacts[(int) $m['id']] ?? [];
        $out[(int) $m['ward']][] = $m;
    }
    return $out;
}

function schools_list(bool $activeOnly = true): array
{
    return q_all('SELECT * FROM schools' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order, id');
}

function people_list(bool $activeOnly = true): array
{
    return q_all('SELECT * FROM people' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order, id');
}

/** Fixed problems for the public before/after list. */
function fixed_problems(int $limit = 30): array
{
    $rows = q_all(
        "SELECT id, place, message, public_title, public_text, fixed_at, updated_at FROM problems
         WHERE status = 'fixed' AND is_public = 1 AND has_before = 1 AND has_after = 1
         ORDER BY COALESCE(fixed_at, created_at) DESC LIMIT " . (int) $limit
    );
    $out = [];
    foreach ($rows as $r) {
        $v = substr(md5((string) $r['updated_at']), 0, 8);
        $out[] = [
            'id' => 'P-' . str_pad((string) $r['id'], 4, '0', STR_PAD_LEFT),
            'place' => $r['public_title'] ?: (string) $r['place'],
            'problem' => $r['public_text'] ?: (string) $r['message'],
            'beforeUrl' => '/media/problem/' . $r['id'] . '/before.jpg?v=' . $v,
            'afterUrl' => '/media/problem/' . $r['id'] . '/after.jpg?v=' . $v,
        ];
    }
    return $out;
}

function problem_code(int $id): string
{
    return 'P-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
}

/** Count one page view for today. Never fails the page. */
function count_view(string $path): void
{
    $ua = strtolower((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if ($ua === '' || preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|curl|wget|python|monitor/', $ua)) {
        return;
    }
    try {
        q('INSERT INTO page_views (day, path, views) VALUES (CURDATE(), ?, 1) ON DUPLICATE KEY UPDATE views = views + 1', [mb_substr($path, 0, 64)]);
    } catch (Throwable $e) {
        error_log('count_view: ' . $e->getMessage());
    }
}

/* ---------- News ---------- */

/** Published news, newest first. */
function news_list(int $limit = 50, int $offset = 0): array
{
    try {
        return q_all('SELECT * FROM news WHERE is_published = 1 AND published_at <= NOW() ORDER BY published_at DESC, id DESC LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset);
    } catch (Throwable $e) {
        error_log('news_list: ' . $e->getMessage());
        return [];
    }
}

function news_count(): int
{
    try {
        return (int) q_val('SELECT COUNT(*) FROM news WHERE is_published = 1 AND published_at <= NOW()');
    } catch (Throwable $e) {
        return 0;
    }
}

/** Public address of a post: /news/12 or /news/12-some-slug. */
function news_path(array $n): string
{
    return '/news/' . (int) $n['id'] . (!empty($n['slug']) ? '-' . $n['slug'] : '');
}

/** Lower-case ASCII slug from admin input, or ''. */
function make_slug(string $s): string
{
    $s = strtolower(trim($s));
    $s = (string) preg_replace('/[^a-z0-9]+/', '-', $s);
    return substr(trim($s, '-'), 0, 100);
}

function news_photo_path(string $file): string
{
    return upload_dir('news') . '/' . basename($file);
}

/** Plain text with blank lines between paragraphs -> safe HTML paragraphs. */
function text_paragraphs(?string $text): string
{
    $out = '';
    foreach (preg_split('/\R{2,}/u', trim((string) $text)) ?: [] as $para) {
        if (trim($para) !== '') {
            $out .= '<p>' . nl2br(e(trim($para)), false) . "</p>\n";
        }
    }
    return $out;
}

/** 2026-12-21 10:00:00 -> ২১ ডিসেম্বর ২০২৬ */
function bn_date(?string $sql): string
{
    $t = $sql ? strtotime($sql) : false;
    if (!$t) {
        return '';
    }
    $months = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
    return bn(date('j', $t)) . ' ' . $months[(int) date('n', $t) - 1] . ' ' . bn(date('Y', $t));
}

/* ---------- Phone numbers ---------- */

/** Active numbers grouped: ['national' => [...], 'local' => [...]]. */
function phone_numbers_grouped(bool $activeOnly = true): array
{
    $out = ['local' => [], 'national' => []];
    try {
        foreach (q_all('SELECT * FROM phone_numbers' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order, id') as $r) {
            $out[$r['group_name'] === 'national' ? 'national' : 'local'][] = $r;
        }
    } catch (Throwable $e) {
        error_log('phone_numbers: ' . $e->getMessage());
    }
    return $out;
}

/** tel: link target for any number: short hotlines stay as they are, mobiles get +88. */
function tel_href(string $number): string
{
    $d = preg_replace('/[^\d+]/', '', ascii_digits($number));
    if (bd_mobile($d)) {
        return phone_tel((string) bd_mobile($d));
    }
    return $d;
}

/** Number as shown on the page, in Bangla digits. */
function number_display(string $number): string
{
    $d = preg_replace('/[^\d+]/', '', ascii_digits($number));
    if ($m = bd_mobile($d)) {
        return phone_display($m);
    }
    return bn($number);
}
