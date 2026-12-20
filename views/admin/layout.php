<?php
/** @var string $body @var ?array $user */
$nav = $nav ?? '';
$icons = [
    'dashboard' => '<path d="M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z"/>',
    'problems' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4M12 17h.01"/>',
    'stories' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    'alerts' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
    'mosques' => '<path d="M3 21h18M5 21V11a7 7 0 0 1 14 0v10M12 4V2M9 21v-4a3 3 0 0 1 6 0v4"/>',
    'schools' => '<path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
    'people' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    'news' => '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8M15 18h-5M10 6h8v4h-8z"/>',
    'numbers' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
    'seo' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    'users' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    'account' => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
];
function hs_icon(string $d): string { return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>'; }
$groups = [
    'Inbox' => ['dashboard' => ['Dashboard', '/admin'], 'problems' => ['Problems', '/admin/problems'], 'stories' => ['Stories', '/admin/stories'], 'alerts' => ['Alert sign-ups', '/admin/alerts']],
    'Website content' => ['mosques' => ['Mosques', '/admin/mosques'], 'schools' => ['Schools', '/admin/schools'], 'people' => ['People', '/admin/people'], 'news' => ['News', '/admin/news'], 'numbers' => ['Phone numbers', '/admin/numbers'], 'seo' => ['SEO (Google)', '/admin/seo'], 'settings' => ['Settings', '/admin/settings']],
    'Access' => ['users' => ['Admins', '/admin/users'], 'account' => ['My password', '/admin/account']],
];
// Hide what this role cannot open.
foreach (['alerts' => 'Inbox', 'settings' => 'Website content', 'seo' => 'Website content', 'users' => 'Access'] as $k => $g) {
    if ($user && !can($k === 'seo' ? 'settings' : $k, $user)) {
        unset($groups[$g][$k]);
    }
}
$flash = flash();
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title ?? 'Admin') ?> · Hello Shikalbaha admin</title>
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="stylesheet" href="/admin-assets/admin.css?v=20261221a">
<script src="/admin-assets/basecoat.min.js?v=20261217a" defer></script>
</head>
<body class="bg-muted/30">
<?php if ($user): ?>
<aside class="sidebar" data-side="left" aria-hidden="false" id="admin-sidebar">
  <nav aria-label="Admin navigation">
    <header>
      <a href="/admin" class="flex items-center gap-2 px-2 py-1.5">
        <img src="/logo-128.webp" alt="" width="32" height="32" class="rounded-full">
        <span class="grid leading-tight"><b class="text-sm">Hello Shikalbaha</b><span class="text-xs text-muted-foreground"><?= e(ADMIN_ROLES[$user['role']] ?? 'Admin') ?></span></span>
      </a>
    </header>
    <section class="scrollbar">
      <?php foreach ($groups as $label => $items): ?>
      <div role="group" aria-labelledby="g-<?= e(md5($label)) ?>">
        <h3 id="g-<?= e(md5($label)) ?>"><?= e($label) ?></h3>
        <ul>
          <?php foreach ($items as $k => [$text, $href]): ?>
          <li><a href="<?= e($href) ?>"<?= $nav === $k ? ' aria-current="page"' : '' ?>><?= hs_icon($icons[$k]) ?><span><?= e($text) ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </section>
    <footer class="p-2">
      <a href="/" target="_blank" class="btn w-full" data-variant="outline" data-size="sm">Open website</a>
      <form method="post" action="/admin/logout" class="mt-2"><?= csrf_field() ?><button class="btn w-full" data-variant="ghost" data-size="sm" type="submit">Sign out (<?= e($user['name']) ?>)</button></form>
    </footer>
  </nav>
</aside>
<main class="min-h-screen">
  <header class="flex items-center gap-3 border-b bg-background px-4 py-3 md:px-8">
    <button type="button" class="btn" data-variant="ghost" data-size="icon" aria-label="Show or hide menu" onclick="document.dispatchEvent(new CustomEvent('basecoat:sidebar'))"><?= hs_icon('<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 3v18"/>') ?></button>
    <h1 class="text-lg font-semibold"><?= e($title ?? 'Admin') ?></h1>
  </header>
  <div class="mx-auto max-w-6xl p-4 md:p-8">
    <?php if ($flash): ?>
    <div class="alert mb-6"<?= $flash['kind'] === 'error' ? ' data-variant="destructive"' : '' ?> role="status"><h2><?= e($flash['msg']) ?></h2></div>
    <?php endif; ?>
    <?= $body ?>
  </div>
</main>
<?php else: ?>
<main class="flex min-h-screen items-center justify-center p-4">
  <div class="w-full max-w-sm">
    <div class="mb-6 flex flex-col items-center gap-2 text-center">
      <img src="/logo-128.webp" alt="" width="56" height="56" class="rounded-full">
      <p class="text-sm text-muted-foreground">Hello Shikalbaha admin</p>
    </div>
    <?php if ($flash): ?>
    <div class="alert mb-4"<?= $flash['kind'] === 'error' ? ' data-variant="destructive"' : '' ?> role="status"><h2><?= e($flash['msg']) ?></h2></div>
    <?php endif; ?>
    <?= $body ?>
  </div>
</main>
<?php endif; ?>
</body>
</html>
