<?php
declare(strict_types=1);

/**
 * POST /api/form — the public forms. Replies like the old Google Apps Script did,
 * so site.js works unchanged: {ok:true} / {ok:true,duplicate:true} / {ok:false,error:'...'}.
 */
function api_form(): never
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_out(['ok' => false, 'error' => 'method'], 405);
    }
    $p = $_POST;
    // Honeypot: real visitors never fill this. Pretend success so bots move on.
    if (!empty($p['website'])) {
        json_out(['ok' => true]);
    }
    $form = (string) ($p['form'] ?? '');
    $page = clean_text($p['page'] ?? '', 120);

    try {
        switch ($form) {
            case 'alert-signup':
                if (!rate_ok('alert', 10, 600)) {
                    json_out(['ok' => false, 'error' => 'too-many'], 429);
                }
                $phone = bd_mobile((string) ($p['phone'] ?? ''));
                if (!$phone) {
                    json_out(['ok' => false, 'error' => 'invalid-phone']);
                }
                $st = q('INSERT IGNORE INTO alert_signups (phone, page, created_at) VALUES (?, ?, ?)', [$phone, $page, now_sql()]);
                json_out($st->rowCount() === 0 ? ['ok' => true, 'duplicate' => true] : ['ok' => true]);

            case 'story':
            case 'story-quick':
                if (!rate_ok('story', 10, 600)) {
                    json_out(['ok' => false, 'error' => 'too-many'], 429);
                }
                $contact = contact_value((string) ($p['contact'] ?? ''));
                if (!$contact) {
                    json_out(['ok' => false, 'error' => 'missing-contact']);
                }
                $name = clean_text($p['name'] ?? '', 190);
                $message = clean_text($p['message'] ?? '', 5000);
                if ($form === 'story' && ($name === '' || $message === '')) {
                    json_out(['ok' => false, 'error' => 'missing-fields']);
                }
                q('INSERT INTO stories (source, name, contact, message, page, created_at) VALUES (?, ?, ?, ?, ?, ?)',
                    [$form, $name ?: null, $contact, $message ?: null, $page, now_sql()]);
                json_out(['ok' => true]);

            case 'problem':
                if (!rate_ok('problem', 5, 600)) {
                    json_out(['ok' => false, 'error' => 'too-many'], 429);
                }
                $contact = contact_value((string) ($p['contact'] ?? '')) ?? clean_text($p['contact'] ?? '', 190);
                $message = clean_text($p['message'] ?? '', 5000);
                if ($contact === '' || $message === '') {
                    json_out(['ok' => false, 'error' => 'missing-fields']);
                }
                $jpeg = image_from_data_url((string) ($p['image'] ?? ''));
                if ($jpeg === null) {
                    json_out(['ok' => false, 'error' => 'bad-image']);
                }
                q('INSERT INTO problems (name, contact, place, message, page, created_at) VALUES (?, ?, ?, ?, ?, ?)', [
                    clean_text($p['name'] ?? '', 190) ?: null, $contact, clean_text($p['place'] ?? '', 255) ?: null, $message, $page, now_sql(),
                ]);
                $id = (int) db()->lastInsertId();
                if (file_put_contents(problem_photo_path($id, 'before'), $jpeg) === false) {
                    q('DELETE FROM problems WHERE id = ?', [$id]);
                    json_out(['ok' => false, 'error' => 'server'], 500);
                }
                q('UPDATE problems SET has_before = 1 WHERE id = ?', [$id]);
                json_out(['ok' => true, 'id' => problem_code($id)]);
        }
    } catch (Throwable $e) {
        error_log('api_form: ' . $e->getMessage());
        json_out(['ok' => false, 'error' => 'server'], 500);
    }
    json_out(['ok' => false, 'error' => 'unknown-form'], 400);
}

/** GET /api/problems — fixed problems with before/after photos. */
function api_problems(): never
{
    try {
        $items = fixed_problems();
    } catch (Throwable $e) {
        error_log('api_problems: ' . $e->getMessage());
        json_out(['ok' => false, 'error' => 'server'], 500);
    }
    header('Cache-Control: public, max-age=120');
    echo json_encode(['ok' => true, 'items' => $items], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * GET /media/problem/{id}/{before|after}.jpg
 * Public only for published fixed problems; admins can see every photo.
 */
function media_problem(int $id, string $which): never
{
    $row = q_one('SELECT status, is_public FROM problems WHERE id = ?', [$id]);
    if (!$row) {
        http_response_code(404);
        exit;
    }
    $public = $row['status'] === 'fixed' && (int) $row['is_public'] === 1;
    if (!$public && !admin_user()) {
        http_response_code(404);
        exit;
    }
    send_jpeg(problem_photo_path($id, $which), $public);
}

/** GET /media/person/{file}.jpg */
function media_person(string $file): never
{
    if (!preg_match('/^[a-f0-9]{16,40}\.jpg$/', $file)) {
        http_response_code(404);
        exit;
    }
    send_jpeg(person_photo_path($file), true);
}

function media_news(string $file): never
{
    if (!preg_match('/^[a-f0-9]{16,40}\.jpg$/', $file)) {
        http_response_code(404);
        exit;
    }
    send_jpeg(news_photo_path($file), true);
}

/** One news post. Wrong or missing slug -> 301 to the right address. */
function news_page(int $id, string $slug): never
{
    $n = q_one('SELECT * FROM news WHERE id = ? AND is_published = 1 AND published_at <= NOW()', [$id]);
    if (!$n) {
        not_found();
    }
    if ($slug !== (string) ($n['slug'] ?? '')) {
        redirect(news_path($n), 301);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        http_response_code(405);
        exit;
    }
    $desc = trim((string) ($n['summary'] ?: mb_substr(preg_replace('/\s+/u', ' ', (string) $n['body']), 0, 155)));
    $meta = [
        'title' => $n['title'] . ' | হ্যালো শিকলবাহা',
        'description' => $desc,
        'canonical' => news_path($n),
        'nav' => 'news',
        'article' => [
            'published' => date('c', strtotime((string) $n['published_at']) ?: time()),
            'modified' => date('c', strtotime((string) max($n['published_at'], $n['updated_at'])) ?: time()),
        ],
    ];
    if (!empty($n['photo'])) {
        $meta['image'] = 'media/news/' . $n['photo'];
        $meta['image_alt'] = $n['photo_alt'] ?: $n['title'];
        $meta['image_size_unknown'] = true;
    }
    count_view('news/' . $id);
    header('Content-Type: text/html; charset=utf-8');
    echo render_page('news', ['article' => $n, 'meta' => $meta]);
    exit;
}
