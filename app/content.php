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
