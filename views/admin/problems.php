<?php $title = 'Problems'; require __DIR__ . '/_status.php';
$filters = ['open' => 'Open', 'new' => 'New', 'in_progress' => 'Working on it', 'fixed' => 'Fixed', 'rejected' => 'Not taken up', 'all' => 'All']; ?>
<div class="mb-4 flex flex-wrap gap-2">
  <?php foreach ($filters as $k => $label):
    $n = $k === 'open' ? ($tabs['new'] ?? 0) + ($tabs['in_progress'] ?? 0) : ($k === 'all' ? array_sum($tabs) : ($tabs[$k] ?? 0)); ?>
  <a href="/admin/problems?status=<?= $k ?>" class="btn" data-size="sm" data-variant="<?= $status === $k ? 'primary' : 'outline' ?>"><?= e($label) ?> <span class="opacity-70"><?= $n ?></span></a>
  <?php endforeach; ?>
</div>
<div class="card">
  <section class="p-0">
  <?php if (!$rows): ?><p class="p-6 text-sm text-muted-foreground">Nothing here.</p><?php else: ?>
  <div class="overflow-x-auto">
  <table class="table">
    <thead><tr><th>ID</th><th>Photo</th><th>Where / what</th><th>From</th><th>Status</th><th>On site</th><th>Sent</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): $on = $p['status'] === 'fixed' && $p['is_public'] && $p['has_before'] && $p['has_after']; ?>
      <tr>
        <td><a class="font-medium hover:underline" href="/admin/problems/<?= (int) $p['id'] ?>"><?= e(problem_code((int) $p['id'])) ?></a></td>
        <td><?php if ($p['has_before']): ?><a href="/admin/problems/<?= (int) $p['id'] ?>"><img src="/media/problem/<?= (int) $p['id'] ?>/before.jpg" alt="" class="h-12 w-16 rounded object-cover" loading="lazy"></a><?php endif; ?></td>
        <td class="max-w-md"><b><?= e($p['place']) ?></b><br><span class="text-muted-foreground"><?= e(mb_strimwidth((string) $p['message'], 0, 120, '…')) ?></span></td>
        <td><?= e($p['name']) ?><br><span class="text-muted-foreground"><?= e($p['contact']) ?></span></td>
        <td><?= problem_badge($p['status']) ?></td>
        <td><?= $on ? '<span class="badge" data-variant="primary">Shown</span>' : '<span class="text-muted-foreground text-xs">No</span>' ?></td>
        <td class="whitespace-nowrap text-muted-foreground"><?= e(fmt_time($p['created_at'])) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <?php endif; ?>
  </section>
</div>
