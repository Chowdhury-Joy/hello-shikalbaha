<?php $title = 'Phone numbers'; ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
  <p class="text-sm text-muted-foreground">Numbers on the জরুরি নম্বর page. Add only numbers you have checked, from an official source or by calling.</p>
  <a class="btn" href="/admin/numbers/new">Add number</a>
</div>
<?php foreach (['local' => 'Local (Shikalbaha and Karnaphuli)', 'national' => 'National hotlines'] as $g => $label): ?>
<h2 class="mb-2 mt-6 font-semibold"><?= e($label) ?></h2>
<div class="card"><section class="p-0"><div class="overflow-x-auto"><table class="table">
  <thead><tr><th>Name</th><th>Number</th><th>Note</th><th>Order</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($groups[$g] as $r): ?>
    <tr class="<?= $r['is_active'] ? '' : 'opacity-50' ?>"><td class="font-medium"><?= e($r['name']) ?></td><td class="font-mono whitespace-nowrap"><?= e($r['number']) ?></td><td class="text-sm text-muted-foreground"><?= e($r['note']) ?></td><td class="text-muted-foreground"><?= (int) $r['sort_order'] ?></td>
    <td class="text-right"><a class="btn" data-variant="outline" data-size="sm" href="/admin/numbers/<?= (int) $r['id'] ?>">Edit</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$groups[$g]): ?><tr><td colspan="5" class="text-muted-foreground">None yet. The page shows a placeholder until you add some.</td></tr><?php endif; ?>
  </tbody>
</table></div></section></div>
<?php endforeach; ?>
