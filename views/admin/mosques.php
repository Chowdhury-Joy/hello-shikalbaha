<?php $title = 'Mosques'; $total = array_sum(array_map('count', $wards)); ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
  <p class="text-sm text-muted-foreground"><?= $total ?> mosques in <?= count($wards) ?> wards. The mosques page on the website updates as soon as you save.</p>
  <a class="btn" href="/admin/mosques/new">Add mosque</a>
</div>
<div class="grid gap-6">
<?php foreach ($wards as $w => $list): ?>
  <div class="card" id="ward-<?= $w ?>">
    <header class="flex flex-row items-center justify-between"><div><h2>Ward <?= $w ?></h2><p><?= count($list) ?> mosques</p></div><a class="btn" data-variant="outline" data-size="sm" href="/admin/mosques/new?ward=<?= $w ?>">Add to ward <?= $w ?></a></header>
    <section class="p-0"><div class="overflow-x-auto"><table class="table">
      <thead><tr><th>Name</th><th>People</th><th>Order</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($list as $m): ?>
        <tr class="<?= $m['is_active'] ? '' : 'opacity-50' ?>">
          <td class="font-medium"><?= e($m['name']) ?><?= $m['is_active'] ? '' : ' <span class="badge" data-variant="outline">Hidden</span>' ?></td>
          <td class="text-sm"><?php foreach ($m['contacts'] as $c): ?><div><span class="text-muted-foreground"><?= e($c['role']) ?>:</span> <?= e($c['name']) ?><?= $c['phone'] ? ' · ' . e($c['phone']) : '' ?></div><?php endforeach; ?></td>
          <td class="text-muted-foreground"><?= (int) $m['sort_order'] ?></td>
          <td class="text-right"><a class="btn" data-variant="outline" data-size="sm" href="/admin/mosques/<?= (int) $m['id'] ?>">Edit</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div></section>
  </div>
<?php endforeach; ?>
</div>
