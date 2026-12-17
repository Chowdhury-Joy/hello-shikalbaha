<?php $title = 'Alert sign-ups'; ?>
<div class="card">
  <header><h2><?= $total ?> phone numbers</h2><p>People who asked to be told when the missing child alert starts. Remove a number whenever someone asks.</p></header>
  <section class="grid gap-4">
    <div class="flex flex-wrap items-center gap-2">
      <form method="get" class="flex gap-2"><input class="input" name="q" value="<?= e($search) ?>" placeholder="Find a number"><button class="btn" data-variant="outline" type="submit">Find</button></form>
      <a class="btn" data-variant="outline" href="/admin/alerts.csv">Download CSV</a>
    </div>
    <?php if (!$rows): ?><p class="text-sm text-muted-foreground">No numbers<?= $search !== '' ? ' match' : ' yet' ?>.</p><?php else: ?>
    <div class="overflow-x-auto"><table class="table">
      <thead><tr><th>Phone</th><th>Signed up</th><th>Page</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td class="font-mono"><?= e($r['phone']) ?></td><td class="text-muted-foreground"><?= e(fmt_time($r['created_at'])) ?></td><td class="text-muted-foreground"><?= e($r['page']) ?></td>
        <td class="text-right"><form method="post" action="/admin/alerts/<?= (int) $r['id'] ?>/delete" onsubmit="return confirm('Remove <?= e($r['phone']) ?> from the list?')"><?= csrf_field() ?><button class="btn" data-size="sm" data-variant="ghost" type="submit">Remove</button></form></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
</div>
