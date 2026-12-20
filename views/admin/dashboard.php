<?php $title = 'Dashboard'; require __DIR__ . '/_status.php';
$max = max(1, ...array_map(fn($d) => (int) $d['v'], $days ?: [['v' => 1]])); ?>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  <a href="/admin/problems?status=new" class="card"><section><p class="text-sm text-muted-foreground">New problems</p><p class="text-3xl font-semibold"><?= $counts['problems_new'] ?></p><p class="text-xs text-muted-foreground"><?= $counts['problems_open'] ?> open, <?= $counts['problems_fixed'] ?> fixed</p></section></a>
  <a href="/admin/stories" class="card"><section><p class="text-sm text-muted-foreground">New stories</p><p class="text-3xl font-semibold"><?= $counts['stories_new'] ?></p><p class="text-xs text-muted-foreground">From the contact and home page forms</p></section></a>
  <?php if (can('alerts')): ?><a href="/admin/alerts" class="card"><section><p class="text-sm text-muted-foreground">Alert sign-ups</p><p class="text-3xl font-semibold"><?= $counts['alerts'] ?></p><p class="text-xs text-muted-foreground">Phone numbers on the list</p></section></a><?php endif; ?>
  <div class="card"><section><p class="text-sm text-muted-foreground">Real page views today</p><p class="text-3xl font-semibold"><?= $counts['views_today'] ?></p><p class="text-xs text-muted-foreground"><?= $counts['views_7d'] ?> in the last 7 days</p></section></div>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
  <div class="card">
    <header><h2>Page views, last 14 days</h2><p>Counted by the server. The number on the home page is still the display figure.</p></header>
    <section>
      <?php if (!$days): ?><p class="text-sm text-muted-foreground">No views counted yet.</p><?php else: ?>
      <div class="flex h-40 items-end gap-1">
        <?php foreach ($days as $d): ?>
        <div class="flex flex-1 flex-col items-center gap-1" title="<?= e($d['day']) ?>: <?= (int) $d['v'] ?>">
          <div class="w-full rounded-sm bg-primary" style="height: <?= max(2, (int) round(((int) $d['v'] / $max) * 140)) ?>px"></div>
          <span class="text-[10px] text-muted-foreground"><?= e(date('j', strtotime($d['day']))) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php if ($topPages): ?>
      <table class="table mt-4"><thead><tr><th>Page (7 days)</th><th class="text-right">Views</th></tr></thead><tbody>
        <?php foreach ($topPages as $tp): ?><tr><td><?= e($tp['path']) ?></td><td class="text-right"><?= (int) $tp['v'] ?></td></tr><?php endforeach; ?>
      </tbody></table>
      <?php endif; ?>
    </section>
  </div>
  <div class="grid gap-6">
    <div class="card">
      <header><h2>Latest problems</h2></header>
      <section>
        <?php if (!$latestProblems): ?><p class="text-sm text-muted-foreground">No problem reports yet.</p><?php endif; ?>
        <ul class="grid gap-3">
          <?php foreach ($latestProblems as $p): ?>
          <li class="flex items-start justify-between gap-3"><a class="text-sm hover:underline" href="/admin/problems/<?= (int) $p['id'] ?>"><b><?= e(problem_code((int) $p['id'])) ?></b> <?= e($p['place']) ?><br><span class="text-muted-foreground"><?= e(mb_strimwidth((string) $p['message'], 0, 90, '…')) ?></span></a><?= problem_badge($p['status']) ?></li>
          <?php endforeach; ?>
        </ul>
      </section>
    </div>
    <div class="card">
      <header><h2>Latest stories</h2></header>
      <section>
        <?php if (!$latestStories): ?><p class="text-sm text-muted-foreground">No stories yet.</p><?php endif; ?>
        <ul class="grid gap-3">
          <?php foreach ($latestStories as $s): ?>
          <li class="text-sm"><b><?= e($s['name'] ?: $s['contact']) ?></b> <span class="text-muted-foreground">· <?= e(fmt_time($s['created_at'])) ?></span><br><span class="text-muted-foreground"><?= e(mb_strimwidth((string) ($s['message'] ?? '(quick form, contact only)'), 0, 110, '…')) ?></span></li>
          <?php endforeach; ?>
        </ul>
        <a class="btn mt-4" data-variant="outline" data-size="sm" href="/admin/stories">Open stories</a>
      </section>
    </div>
  </div>
</div>
