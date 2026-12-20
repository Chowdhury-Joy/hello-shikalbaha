<?php
declare(strict_types=1);

/* ---------- Session, sign-in, CSRF ---------- */

function admin_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $dir = storage_path('sessions');
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    if (is_dir($dir) && is_writable($dir)) {
        session_save_path($dir);
    }
    session_name('hs_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', '43200');
    session_start();
}

function admin_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $user = null;
    if (!isset($_COOKIE['hs_admin'])) {
        return null;
    }
    admin_session();
    $id = (int) ($_SESSION['admin_id'] ?? 0);
    if ($id > 0 && (time() - (int) ($_SESSION['seen'] ?? 0)) < 43200) {
        $u = q_one('SELECT id, name, email, role FROM admins WHERE id = ? AND is_active = 1', [$id]);
        if ($u) {
            $_SESSION['seen'] = time();
            $user = $u;
        }
    }
    return $user;
}

function require_admin(): array
{
    $u = admin_user();
    if (!$u) {
        redirect('/admin/login');
    }
    return $u;
}

/* ---------- Roles ---------- */

const ADMIN_ROLES = ['super_admin' => 'Super-admin', 'client_admin' => 'Client admin', 'editor' => 'Editor'];

// What each role may do beyond editing content. Editors get none of these.
const ROLE_PERMISSIONS = [
    'super_admin' => ['delete', 'alerts', 'settings', 'users'],
    'client_admin' => ['delete', 'alerts', 'settings', 'users'],
    'editor' => [],
];

function can(string $perm, ?array $u = null): bool
{
    $u = $u ?? admin_user();
    return $u !== null && in_array($perm, ROLE_PERMISSIONS[$u['role'] ?? ''] ?? [], true);
}

// Roles this admin may add, change, or turn on and off: super-admins manage every
// role, client admins manage editors only.
function manageable_roles(array $u): array
{
    return match ($u['role'] ?? '') {
        'super_admin' => array_keys(ADMIN_ROLES),
        'client_admin' => ['editor'],
        default => [],
    };
}

function require_can(string $perm): void
{
    if (!can($perm)) {
        admin_forbidden();
    }
}

function admin_forbidden(): never
{
    http_response_code(403);
    admin_render('forbidden', ['nav' => '']);
}

function csrf_token(): string
{
    admin_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    admin_session();
    $t = (string) ($_POST['_csrf'] ?? '');
    if ($t === '' || !hash_equals((string) ($_SESSION['csrf'] ?? ''), $t)) {
        http_response_code(400);
        echo 'The form expired. Go back, reload the page and try again.';
        exit;
    }
}

function flash(?string $msg = null, string $kind = 'ok'): ?array
{
    admin_session();
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'kind' => $kind];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function admin_render(string $view, array $vars = []): never
{
    header('Cache-Control: no-store');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    $vars['user'] = $vars['user'] ?? admin_user();
    $vars['body'] = view('admin/' . $view, $vars);
    echo view('admin/layout', $vars);
    exit;
}

function post(string $k, int $max = 5000): string
{
    return clean_text($_POST[$k] ?? '', $max);
}

function admin_count(): int
{
    return (int) q_val('SELECT COUNT(*) FROM admins');
}

/* ---------- Router ---------- */

function admin_dispatch(string $path): never
{
    $m = $_SERVER['REQUEST_METHOD'];
    $path = rtrim($path, '/') ?: '/admin';

    if ($path === '/admin/setup') {
        admin_setup();
    }
    if ($path === '/admin/login') {
        admin_login();
    }
    if ($path === '/admin/logout' && $m === 'POST') {
        csrf_check();
        $_SESSION = [];
        session_destroy();
        redirect('/admin/login');
    }

    $user = require_admin();
    if ($m === 'POST') {
        csrf_check();
    }

    if ($path === '/admin') {
        admin_dashboard();
    }
    if ($path === '/admin/problems') {
        admin_problems();
    }
    if (preg_match('#^/admin/problems/(\d+)(/delete)?$#', $path, $x)) {
        empty($x[2]) ? admin_problem((int) $x[1]) : admin_delete_row('problems', (int) $x[1], '/admin/problems');
    }
    if ($path === '/admin/stories') {
        admin_stories();
    }
    if (preg_match('#^/admin/stories/(\d+)(/delete)?$#', $path, $x) && $m === 'POST') {
        empty($x[2]) ? admin_story_update((int) $x[1]) : admin_delete_row('stories', (int) $x[1], '/admin/stories');
    }
    if (str_starts_with($path, '/admin/alerts')) {
        require_can('alerts');
    }
    if (preg_match('#/delete$#', $path)) {
        require_can('delete');
    }
    if ($path === '/admin/alerts') {
        admin_alerts();
    }
    if ($path === '/admin/alerts.csv') {
        admin_alerts_csv();
    }
    if (preg_match('#^/admin/alerts/(\d+)/delete$#', $path, $x) && $m === 'POST') {
        admin_delete_row('alert_signups', (int) $x[1], '/admin/alerts');
    }
    foreach (['mosques', 'schools', 'people'] as $t) {
        if ($path === "/admin/$t") {
            ('admin_' . $t)();
        }
        if (preg_match("#^/admin/$t/(new|\\d+)(/delete)?$#", $path, $x)) {
            if (!empty($x[2])) {
                if ($m !== 'POST') {
                    not_found();
                }
                admin_delete_row($t, (int) $x[1], "/admin/$t");
            }
            ('admin_' . rtrim($t === 'people' ? 'person' : $t, 's') . '_form')($x[1] === 'new' ? null : (int) $x[1]);
        }
    }
    if ($path === '/admin/news') {
        admin_news();
    }
    if (preg_match('#^/admin/news/(new|\d+)(/delete)?$#', $path, $x)) {
        if (!empty($x[2])) {
            admin_delete_row('news', (int) $x[1], '/admin/news');
        }
        admin_news_form($x[1] === 'new' ? null : (int) $x[1]);
    }
    if ($path === '/admin/numbers') {
        admin_numbers();
    }
    if (preg_match('#^/admin/numbers/(new|\d+)(/delete)?$#', $path, $x)) {
        if (!empty($x[2])) {
            admin_delete_row('phone_numbers', (int) $x[1], '/admin/numbers');
        }
        admin_number_form($x[1] === 'new' ? null : (int) $x[1]);
    }
    if ($path === '/admin/settings') {
        require_can('settings');
        admin_settings();
    }
    if ($path === '/admin/seo') {
        require_can('settings');
        admin_seo();
    }
    if ($path === '/admin/users') {
        require_can('users');
        admin_users($user);
    }
    if ($path === '/admin/account') {
        admin_account($user);
    }
    not_found();
}

/* ---------- Setup and sign-in ---------- */

function admin_setup(): never
{
    if (admin_count() > 0) {
        redirect('/admin/login');
    }
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $token = (string) config('setup_token', '');
        if (!rate_ok('setup', 10, 900)) {
            $error = 'Too many tries. Wait 15 minutes.';
        } elseif ($token === '' || $token === 'change-me-too' || !hash_equals($token, (string) ($_POST['token'] ?? ''))) {
            $error = 'The setup code is not right. It is in config/config.php on the server (setup_token).';
        } else {
            $err = admin_validate_new_user(post('name', 120), post('email', 190), (string) ($_POST['password'] ?? ''));
            if ($err) {
                $error = $err;
            } else {
                q('INSERT INTO admins (name, email, password_hash, role) VALUES (?, ?, ?, ?)', [post('name', 120), strtolower(post('email', 190)), password_hash((string) $_POST['password'], PASSWORD_DEFAULT), 'super_admin']);
                flash('Super-admin account created. Sign in now.');
                redirect('/admin/login');
            }
        }
    }
    admin_render('setup', ['error' => $error, 'user' => null]);
}

function admin_validate_new_user(string $name, string $email, string $password): ?string
{
    if ($name === '') {
        return 'Enter a name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Enter a valid email.';
    }
    if (strlen($password) < 10) {
        return 'Use a password of at least 10 characters.';
    }
    if (q_val('SELECT id FROM admins WHERE email = ?', [strtolower($email)])) {
        return 'An admin with this email already exists.';
    }
    return null;
}

function admin_login(): never
{
    if (admin_count() === 0) {
        redirect('/admin/setup');
    }
    if (admin_user()) {
        redirect('/admin');
    }
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $email = strtolower(post('email', 190));
        $since = date('Y-m-d H:i:s', time() - 900);
        $fails = (int) q_val('SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND created_at > ?', [ip_hash(), $since]);
        if ($fails >= 8) {
            $error = 'Too many wrong tries. Wait 15 minutes and try again.';
        } else {
            $u = q_one('SELECT * FROM admins WHERE email = ? AND is_active = 1', [$email]);
            if ($u && password_verify((string) ($_POST['password'] ?? ''), $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int) $u['id'];
                $_SESSION['seen'] = time();
                unset($_SESSION['csrf']);
                if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
                    q('UPDATE admins SET password_hash = ? WHERE id = ?', [password_hash((string) $_POST['password'], PASSWORD_DEFAULT), $u['id']]);
                }
                q('UPDATE admins SET last_login_at = ? WHERE id = ?', [now_sql(), $u['id']]);
                redirect('/admin');
            }
            q('INSERT INTO login_attempts (ip_hash, email, created_at) VALUES (?, ?, ?)', [ip_hash(), $email, now_sql()]);
            $error = 'Email or password is wrong.';
        }
    }
    admin_render('login', ['error' => $error, 'user' => null]);
}

/* ---------- Dashboard ---------- */

function admin_dashboard(): never
{
    $counts = [
        'problems_new' => (int) q_val("SELECT COUNT(*) FROM problems WHERE status = 'new'"),
        'problems_open' => (int) q_val("SELECT COUNT(*) FROM problems WHERE status IN ('new','in_progress')"),
        'problems_fixed' => (int) q_val("SELECT COUNT(*) FROM problems WHERE status = 'fixed'"),
        'stories_new' => (int) q_val("SELECT COUNT(*) FROM stories WHERE status = 'new'"),
        'alerts' => (int) q_val('SELECT COUNT(*) FROM alert_signups'),
        'views_today' => (int) q_val('SELECT COALESCE(SUM(views),0) FROM page_views WHERE day = CURDATE()'),
        'views_7d' => (int) q_val('SELECT COALESCE(SUM(views),0) FROM page_views WHERE day > CURDATE() - INTERVAL 7 DAY'),
    ];
    $days = q_all('SELECT day, SUM(views) AS v FROM page_views WHERE day > CURDATE() - INTERVAL 14 DAY GROUP BY day ORDER BY day');
    $topPages = q_all('SELECT path, SUM(views) AS v FROM page_views WHERE day > CURDATE() - INTERVAL 7 DAY GROUP BY path ORDER BY v DESC LIMIT 8');
    $latestProblems = q_all('SELECT id, place, message, status, created_at FROM problems ORDER BY id DESC LIMIT 5');
    $latestStories = q_all('SELECT id, name, contact, message, source, status, created_at FROM stories ORDER BY id DESC LIMIT 5');
    admin_render('dashboard', compact('counts', 'days', 'topPages', 'latestProblems', 'latestStories') + ['nav' => 'dashboard']);
}

/* ---------- Problems ---------- */

const PROBLEM_STATUSES = ['new' => 'New', 'in_progress' => 'Working on it', 'fixed' => 'Fixed', 'rejected' => 'Not taken up'];

function admin_problems(): never
{
    $status = (string) ($_GET['status'] ?? 'open');
    $where = match ($status) {
        'open' => "status IN ('new','in_progress')",
        'new', 'in_progress', 'fixed', 'rejected' => 'status = ' . db()->quote($status),
        default => '1=1',
    };
    $rows = q_all("SELECT * FROM problems WHERE $where ORDER BY id DESC LIMIT 500");
    $tabs = [];
    foreach (q_all('SELECT status, COUNT(*) n FROM problems GROUP BY status') as $r) {
        $tabs[$r['status']] = (int) $r['n'];
    }
    admin_render('problems', ['rows' => $rows, 'status' => $status, 'tabs' => $tabs, 'nav' => 'problems']);
}

function admin_problem(int $id): never
{
    $p = q_one('SELECT * FROM problems WHERE id = ?', [$id]);
    if (!$p) {
        not_found();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $status = (string) ($_POST['status'] ?? $p['status']);
        if (!isset(PROBLEM_STATUSES[$status])) {
            $status = $p['status'];
        }
        $hasAfter = (int) $p['has_after'];
        $after = image_from_upload($_FILES['after_photo'] ?? null);
        if (($_FILES['after_photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE && $after === null) {
            flash('That "after" photo could not be read. Use a JPG or PNG under 8 MB.', 'error');
            redirect('/admin/problems/' . $id);
        }
        if ($after !== null) {
            file_put_contents(problem_photo_path($id, 'after'), $after);
            $hasAfter = 1;
        }
        if (!empty($_POST['remove_after']) && $after === null) {
            @unlink(problem_photo_path($id, 'after'));
            $hasAfter = 0;
        }
        $isPublic = !empty($_POST['is_public']) ? 1 : 0;
        $fixedAt = $p['fixed_at'];
        if ($status === 'fixed' && !$fixedAt) {
            $fixedAt = now_sql();
        }
        if ($status !== 'fixed') {
            $fixedAt = null;
        }
        q('UPDATE problems SET status = ?, is_public = ?, has_after = ?, public_title = ?, public_text = ?, admin_note = ?, fixed_at = ? WHERE id = ?', [
            $status, $isPublic, $hasAfter, post('public_title', 255) ?: null, post('public_text', 2000) ?: null, post('admin_note', 5000) ?: null, $fixedAt, $id,
        ]);
        $msg = 'Saved.';
        if ($isPublic && ($status !== 'fixed' || !$hasAfter || !(int) $p['has_before'])) {
            $msg .= ' It will show on the website only once it is marked Fixed and has both photos.';
        }
        flash($msg);
        redirect('/admin/problems/' . $id);
    }
    admin_render('problem', ['p' => $p, 'nav' => 'problems']);
}

/* ---------- Stories ---------- */

function admin_stories(): never
{
    $status = (string) ($_GET['status'] ?? 'inbox');
    $where = match ($status) {
        'inbox' => "status IN ('new','read')",
        'archived' => "status = 'archived'",
        default => '1=1',
    };
    $rows = q_all("SELECT * FROM stories WHERE $where ORDER BY id DESC LIMIT 500");
    admin_render('stories', ['rows' => $rows, 'status' => $status, 'nav' => 'stories']);
}

function admin_story_update(int $id): never
{
    $status = (string) ($_POST['status'] ?? '');
    if (in_array($status, ['new', 'read', 'archived'], true)) {
        q('UPDATE stories SET status = ? WHERE id = ?', [$status, $id]);
    }
    if (isset($_POST['admin_note'])) {
        q('UPDATE stories SET admin_note = ? WHERE id = ?', [post('admin_note') ?: null, $id]);
    }
    flash('Saved.');
    redirect('/admin/stories' . (isset($_POST['back']) ? '?status=' . urlencode((string) $_POST['back']) : ''));
}

/* ---------- Alert sign-ups ---------- */

function admin_alerts(): never
{
    $search = bd_mobile((string) ($_GET['q'] ?? '')) ?? preg_replace('/\D/', '', ascii_digits((string) ($_GET['q'] ?? '')));
    $rows = $search !== ''
        ? q_all('SELECT * FROM alert_signups WHERE phone LIKE ? ORDER BY id DESC LIMIT 500', ['%' . $search . '%'])
        : q_all('SELECT * FROM alert_signups ORDER BY id DESC LIMIT 500');
    $total = (int) q_val('SELECT COUNT(*) FROM alert_signups');
    admin_render('alerts', ['rows' => $rows, 'total' => $total, 'search' => (string) ($_GET['q'] ?? ''), 'nav' => 'alerts']);
}

function admin_alerts_csv(): never
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="alert-signups-' . date('Y-m-d') . '.csv"');
    header('Cache-Control: no-store');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Phone', 'Signed up', 'Page']);
    foreach (q_all('SELECT phone, created_at, page FROM alert_signups ORDER BY id') as $r) {
        fputcsv($out, ["'" . $r['phone'], $r['created_at'], $r['page']]);
    }
    exit;
}

/* ---------- Generic delete ---------- */

function admin_delete_row(string $table, int $id, string $back): never
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        not_found();
    }
    require_can('delete');
    $allowed = ['problems', 'stories', 'alert_signups', 'mosques', 'schools', 'people', 'news', 'phone_numbers'];
    if (!in_array($table, $allowed, true)) {
        not_found();
    }
    if ($table === 'problems') {
        @unlink(problem_photo_path($id, 'before'));
        @unlink(problem_photo_path($id, 'after'));
    }
    if ($table === 'people') {
        $photo = q_val('SELECT photo FROM people WHERE id = ?', [$id]);
        if ($photo) {
            @unlink(person_photo_path((string) $photo));
        }
    }
    if ($table === 'news') {
        $photo = q_val('SELECT photo FROM news WHERE id = ?', [$id]);
        if ($photo) {
            @unlink(news_photo_path((string) $photo));
        }
    }
    q("DELETE FROM `$table` WHERE id = ?", [$id]);
    flash('Deleted.');
    redirect($back);
}

/* ---------- Mosques ---------- */

function admin_mosques(): never
{
    admin_render('mosques', ['wards' => mosques_by_ward(false), 'nav' => 'mosques']);
}

function admin_mosque_form(?int $id): never
{
    $m = $id ? q_one('SELECT * FROM mosques WHERE id = ?', [$id]) : ['id' => null, 'ward' => (int) ($_GET['ward'] ?? 1), 'name' => '', 'sort_order' => 100, 'is_active' => 1];
    if (!$m) {
        not_found();
    }
    $contacts = $id ? q_all('SELECT * FROM mosque_contacts WHERE mosque_id = ? ORDER BY sort_order, id', [$id]) : [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ward = max(1, min(20, (int) ascii_digits((string) ($_POST['ward'] ?? '1'))));
        $name = post('name', 255);
        if ($name === '') {
            flash('Enter the mosque name.', 'error');
            redirect($id ? "/admin/mosques/$id" : '/admin/mosques/new');
        }
        $vals = [$ward, $name, (int) ($_POST['sort_order'] ?? 0), !empty($_POST['is_active']) ? 1 : 0];
        if ($id) {
            q('UPDATE mosques SET ward = ?, name = ?, sort_order = ?, is_active = ? WHERE id = ?', [...$vals, $id]);
        } else {
            q('INSERT INTO mosques (ward, name, sort_order, is_active) VALUES (?, ?, ?, ?)', $vals);
            $id = (int) db()->lastInsertId();
        }
        q('DELETE FROM mosque_contacts WHERE mosque_id = ?', [$id]);
        $roles = (array) ($_POST['c_role'] ?? []);
        foreach ($roles as $i => $role) {
            $role = clean_text($role, 60);
            $cname = clean_text($_POST['c_name'][$i] ?? '', 190);
            if ($role === '' || $cname === '') {
                continue;
            }
            $rawPhone = clean_text($_POST['c_phone'][$i] ?? '', 30);
            $phone = $rawPhone === '' ? null : (bd_mobile($rawPhone) ?? preg_replace('/[^\d+]/', '', ascii_digits($rawPhone)));
            q('INSERT INTO mosque_contacts (mosque_id, role, name, phone, phone_note, sort_order) VALUES (?, ?, ?, ?, ?, ?)', [
                $id, $role, $cname, $phone ?: null, clean_text($_POST['c_note'][$i] ?? '', 120) ?: null, ($i + 1) * 10,
            ]);
        }
        q('UPDATE mosques SET updated_at = NOW() WHERE id = ?', [$id]); // contacts changed: keep the sitemap date right
        flash('Mosque saved.');
        redirect('/admin/mosques#ward-' . $ward);
    }
    admin_render('mosque_form', ['m' => $m, 'contacts' => $contacts, 'nav' => 'mosques']);
}

/* ---------- Schools ---------- */

function admin_schools(): never
{
    admin_render('schools', ['rows' => schools_list(false), 'nav' => 'schools']);
}

function admin_school_form(?int $id): never
{
    $s = $id ? q_one('SELECT * FROM schools WHERE id = ?', [$id]) : ['id' => null, 'name' => '', 'eiin' => '', 'detail_label' => 'অবস্থান', 'detail_value' => '', 'sort_order' => 100, 'is_active' => 1];
    if (!$s) {
        not_found();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = post('name', 255);
        if ($name === '') {
            flash('Enter the school name.', 'error');
            redirect($id ? "/admin/schools/$id" : '/admin/schools/new');
        }
        $vals = [$name, preg_replace('/\D/', '', ascii_digits(post('eiin', 20))) ?: null, post('detail_label', 60) ?: null, post('detail_value', 190) ?: null, (int) ($_POST['sort_order'] ?? 0), !empty($_POST['is_active']) ? 1 : 0];
        if ($id) {
            q('UPDATE schools SET name = ?, eiin = ?, detail_label = ?, detail_value = ?, sort_order = ?, is_active = ? WHERE id = ?', [...$vals, $id]);
        } else {
            q('INSERT INTO schools (name, eiin, detail_label, detail_value, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)', $vals);
        }
        flash('School saved.');
        redirect('/admin/schools');
    }
    admin_render('school_form', ['s' => $s, 'nav' => 'schools']);
}

/* ---------- People ---------- */

function admin_people(): never
{
    admin_render('people', ['rows' => people_list(false), 'nav' => 'people']);
}

function admin_person_form(?int $id): never
{
    $p = $id ? q_one('SELECT * FROM people WHERE id = ?', [$id]) : ['id' => null, 'name' => '', 'summary' => '', 'photo' => null, 'sort_order' => 100, 'is_active' => 1];
    if (!$p) {
        not_found();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = post('name', 190);
        if ($name === '') {
            flash('Enter a name.', 'error');
            redirect($id ? "/admin/people/$id" : '/admin/people/new');
        }
        $photo = $p['photo'];
        $upload = $_FILES['photo'] ?? null;
        if ($upload && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $jpeg = image_from_upload($upload, 1200);
            if ($jpeg === null) {
                flash('That photo could not be read. Use a JPG or PNG under 8 MB.', 'error');
                redirect($id ? "/admin/people/$id" : '/admin/people/new');
            }
            $new = bin2hex(random_bytes(12)) . '.jpg';
            file_put_contents(person_photo_path($new), $jpeg);
            if ($photo) {
                @unlink(person_photo_path($photo));
            }
            $photo = $new;
        } elseif (!empty($_POST['remove_photo']) && $photo) {
            @unlink(person_photo_path($photo));
            $photo = null;
        }
        $vals = [$name, post('summary', 3000) ?: null, $photo, (int) ($_POST['sort_order'] ?? 0), !empty($_POST['is_active']) ? 1 : 0];
        if ($id) {
            q('UPDATE people SET name = ?, summary = ?, photo = ?, sort_order = ?, is_active = ? WHERE id = ?', [...$vals, $id]);
        } else {
            q('INSERT INTO people (name, summary, photo, sort_order, is_active) VALUES (?, ?, ?, ?, ?)', $vals);
        }
        flash('Saved.');
        redirect('/admin/people');
    }
    admin_render('person_form', ['p' => $p, 'nav' => 'people']);
}

/* ---------- Settings ---------- */

const SETTING_FIELDS = [
    'contact_email' => ['Contact email', 'Shown in the footer and on the contact page. Empty = placeholder text.'],
    'contact_phone' => ['Contact phone', 'Bangladeshi mobile, e.g. 01711223344. Empty = placeholder text.'],
    'facebook_url' => ['Facebook page link', 'Full link, e.g. https://www.facebook.com/helloshikalbaha'],
    'whatsapp_number' => ['WhatsApp number', 'International format, e.g. 8801711223344. Empty = the WhatsApp button stays hidden.'],
    'credit_label' => ['Credit banner label', 'Small text on the floating credit banner.'],
    'credit_name' => ['Credit banner name', 'Empty = no credit banner.'],
    'up_office_address' => ['Union Parishad office address', 'Shown on the ইউনিয়ন সেবা page. Empty = placeholder text.'],
    'up_office_phone' => ['Union Parishad office phone', 'Shown on the ইউনিয়ন সেবা page. Empty = placeholder text.'],
    'up_office_hours' => ['Union Parishad office hours', 'In Bangla, e.g. শনি–বৃহস্পতি, সকাল ৯টা–বিকেল ৫টা. Empty = placeholder text.'],
];

function admin_settings(): never
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach (array_keys(SETTING_FIELDS) as $k) {
            $v = post($k, 500);
            if ($k === 'whatsapp_number') {
                $v = preg_replace('/\D/', '', ascii_digits($v));
                if ($v !== '' && str_starts_with($v, '01') && strlen($v) === 11) {
                    $v = '88' . $v;
                }
            }
            if ($k === 'facebook_url' && $v !== '' && !preg_match('#^https://#', $v)) {
                flash('The Facebook link must start with https://', 'error');
                redirect('/admin/settings');
            }
            if ($k === 'contact_email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                flash('The contact email does not look right.', 'error');
                redirect('/admin/settings');
            }
            save_setting($k, $v);
        }
        flash('Settings saved. The website shows them right away.');
        redirect('/admin/settings');
    }
    $values = [];
    foreach (array_keys(SETTING_FIELDS) as $k) {
        $values[$k] = settings()[$k] ?? '';
    }
    admin_render('settings', ['values' => $values, 'fields' => SETTING_FIELDS, 'nav' => 'settings']);
}

/* ---------- SEO ---------- */

function admin_seo(): never
{
    $pages = seo_editable_pages();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach (['google_site_verification', 'bing_site_verification'] as $k) {
            $v = post($k, 200);
            // People often paste the whole tag; keep only the code.
            if (preg_match('/content=["\']([^"\']+)["\']/', $v, $m)) {
                $v = $m[1];
            }
            save_setting($k, preg_replace('/[^A-Za-z0-9_\-]/', '', $v));
        }
        foreach (array_keys($pages) as $k) {
            save_setting('seo_title_' . $k, post('seo_title_' . $k, 120));
            save_setting('seo_desc_' . $k, post('seo_desc_' . $k, 300));
        }
        flash('Saved. Google picks up new titles the next time it visits each page.');
        redirect('/admin/seo');
    }
    $defaults = site_pages();
    admin_render('seo', ['pages' => $pages, 'defaults' => $defaults, 'nav' => 'seo']);
}

/* ---------- News ---------- */

function admin_news(): never
{
    $rows = q_all('SELECT id, slug, title, is_published, published_at, updated_at FROM news ORDER BY COALESCE(published_at, created_at) DESC, id DESC LIMIT 500');
    admin_render('news', ['rows' => $rows, 'nav' => 'news']);
}

function admin_news_form(?int $id): never
{
    $n = $id ? q_one('SELECT * FROM news WHERE id = ?', [$id]) : ['id' => null, 'slug' => '', 'title' => '', 'summary' => '', 'body' => '', 'photo' => null, 'photo_alt' => '', 'is_published' => 0, 'published_at' => null];
    if (!$n) {
        not_found();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $back = $id ? "/admin/news/$id" : '/admin/news/new';
        $title = post('title', 255);
        if ($title === '') {
            flash('Enter a headline.', 'error');
            redirect($back);
        }
        $photo = $n['photo'];
        $upload = $_FILES['photo'] ?? null;
        if ($upload && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $jpeg = image_from_upload($upload, 1600);
            if ($jpeg === null) {
                flash('That photo could not be read. Use a JPG or PNG under 8 MB.', 'error');
                redirect($back);
            }
            $new = bin2hex(random_bytes(12)) . '.jpg';
            file_put_contents(news_photo_path($new), $jpeg);
            if ($photo) {
                @unlink(news_photo_path($photo));
            }
            $photo = $new;
        } elseif (!empty($_POST['remove_photo']) && $photo) {
            @unlink(news_photo_path($photo));
            $photo = null;
        }
        $publish = !empty($_POST['is_published']) ? 1 : 0;
        $date = trim((string) ($_POST['published_at'] ?? ''));
        $publishedAt = $date !== '' && strtotime($date) ? date('Y-m-d H:i:s', strtotime($date)) : null;
        if ($publish && !$publishedAt) {
            $publishedAt = $n['published_at'] ?: now_sql();
        }
        $vals = [make_slug(post('slug', 120)) ?: null, $title, post('summary', 500) ?: null, post('body', 60000) ?: null, $photo, post('photo_alt', 255) ?: null, $publish, $publishedAt];
        if ($id) {
            q('UPDATE news SET slug = ?, title = ?, summary = ?, body = ?, photo = ?, photo_alt = ?, is_published = ?, published_at = ? WHERE id = ?', [...$vals, $id]);
        } else {
            q('INSERT INTO news (slug, title, summary, body, photo, photo_alt, is_published, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)', $vals);
            $id = (int) db()->lastInsertId();
        }
        flash($publish ? 'Saved and on the website.' : 'Saved as a draft. It is not on the website yet.');
        redirect("/admin/news/$id");
    }
    admin_render('news_form', ['n' => $n, 'nav' => 'news']);
}

/* ---------- Phone numbers ---------- */

function admin_numbers(): never
{
    admin_render('numbers', ['groups' => phone_numbers_grouped(false), 'nav' => 'numbers']);
}

function admin_number_form(?int $id): never
{
    $r = $id ? q_one('SELECT * FROM phone_numbers WHERE id = ?', [$id]) : ['id' => null, 'group_name' => 'local', 'name' => '', 'number' => '', 'note' => '', 'sort_order' => 100, 'is_active' => 1];
    if (!$r) {
        not_found();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $back = $id ? "/admin/numbers/$id" : '/admin/numbers/new';
        $name = post('name', 190);
        $number = preg_replace('/[^\d+]/', '', ascii_digits(post('number', 30)));
        if ($name === '' || $number === '') {
            flash('Enter both the name and the number.', 'error');
            redirect($back);
        }
        $number = bd_mobile($number) ?? $number;
        $vals = [($_POST['group_name'] ?? '') === 'national' ? 'national' : 'local', $name, $number, post('note', 255) ?: null, (int) ($_POST['sort_order'] ?? 0), !empty($_POST['is_active']) ? 1 : 0];
        if ($id) {
            q('UPDATE phone_numbers SET group_name = ?, name = ?, number = ?, note = ?, sort_order = ?, is_active = ? WHERE id = ?', [...$vals, $id]);
        } else {
            q('INSERT INTO phone_numbers (group_name, name, number, note, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)', $vals);
        }
        flash('Number saved.');
        redirect('/admin/numbers');
    }
    admin_render('number_form', ['r' => $r, 'nav' => 'numbers']);
}

/* ---------- Admin users ---------- */

function admin_users(array $me): never
{
    $mine = manageable_roles($me);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = (string) ($_POST['action'] ?? '');
        if ($action === 'add') {
            $role = (string) ($_POST['role'] ?? '');
            $err = in_array($role, $mine, true) ? admin_validate_new_user(post('name', 120), post('email', 190), (string) ($_POST['password'] ?? '')) : 'You cannot add that kind of account.';
            if ($err) {
                flash($err, 'error');
            } else {
                q('INSERT INTO admins (name, email, password_hash, role) VALUES (?, ?, ?, ?)', [post('name', 120), strtolower(post('email', 190)), password_hash((string) $_POST['password'], PASSWORD_DEFAULT), $role]);
                flash(ADMIN_ROLES[$role] . ' added. Give them their password in person.');
            }
        } elseif ($action === 'toggle' || $action === 'role') {
            $id = (int) ($_POST['id'] ?? 0);
            $target = q_one('SELECT id, role, is_active FROM admins WHERE id = ?', [$id]);
            $newRole = (string) ($_POST['role'] ?? '');
            if (!$target) {
                flash('That account no longer exists.', 'error');
            } elseif ($id === (int) $me['id']) {
                flash('You cannot change your own account here.', 'error');
            } elseif (!in_array($target['role'], $mine, true) || ($action === 'role' && !in_array($newRole, $mine, true))) {
                flash('You cannot change that account.', 'error');
            } elseif ($target['role'] === 'super_admin' && (int) $target['is_active'] === 1
                && ($action === 'toggle' || $newRole !== 'super_admin')
                && (int) q_val("SELECT COUNT(*) FROM admins WHERE role = 'super_admin' AND is_active = 1") <= 1) {
                flash('There must always be at least one active super-admin.', 'error');
            } elseif ($action === 'toggle') {
                q('UPDATE admins SET is_active = 1 - is_active WHERE id = ?', [$id]);
                flash('Updated.');
            } else {
                q('UPDATE admins SET role = ? WHERE id = ?', [$newRole, $id]);
                flash('Role changed to ' . ADMIN_ROLES[$newRole] . '.');
            }
        }
        redirect('/admin/users');
    }
    $rows = q_all("SELECT id, name, email, role, is_active, last_login_at, created_at FROM admins ORDER BY FIELD(role, 'super_admin', 'client_admin', 'editor'), id");
    admin_render('users', ['rows' => $rows, 'me' => $me, 'mine' => $mine, 'nav' => 'users']);
}

function admin_account(array $me): never
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $u = q_one('SELECT * FROM admins WHERE id = ?', [$me['id']]);
        $new = (string) ($_POST['new_password'] ?? '');
        if (!$u || !password_verify((string) ($_POST['current_password'] ?? ''), $u['password_hash'])) {
            flash('Your current password is not right.', 'error');
        } elseif (strlen($new) < 10) {
            flash('Use a new password of at least 10 characters.', 'error');
        } elseif ($new !== (string) ($_POST['new_password2'] ?? '')) {
            flash('The two new passwords are not the same.', 'error');
        } else {
            q('UPDATE admins SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $me['id']]);
            session_regenerate_id(true);
            flash('Password changed.');
        }
        redirect('/admin/account');
    }
    admin_render('account', ['nav' => 'account']);
}
