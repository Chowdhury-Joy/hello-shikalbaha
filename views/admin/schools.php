<?php $title = 'Schools'; ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
  <p class="text-sm text-muted-foreground"><?= count($rows) ?> schools. The schools page updates as soon as you save.</p>
  <a class="btn" href="/admin/schools/new">Add school</a>
</div>
<div class="card"><section class="p-0"><div class="overflow-x-auto"><table class="table">
  <thead><tr><th>Name</th><th>EIIN</th><th>Detail</th><th>Order</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $s): ?>
    <tr class="<?= $s['is_active'] ? '' : 'opacity-50' ?>"><td class="font-medium"><?= e($s['name']) ?></td><td><?= e($s['eiin']) ?></td><td class="text-sm"><span class="text-muted-foreground"><?= e($s['detail_label']) ?></span> <?= e($s['detail_value']) ?></td><td class="text-muted-foreground"><?= (int) $s['sort_order'] ?></td>
    <td class="text-right"><a class="btn" data-variant="outline" data-size="sm" href="/admin/schools/<?= (int) $s['id'] ?>">Edit</a></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div></section></div>
