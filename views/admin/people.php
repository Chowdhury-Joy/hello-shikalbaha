<?php $title = 'People'; ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
  <p class="text-sm text-muted-foreground">Cards on the মানুষ page. Add a person only with their (or their family's) permission.</p>
  <a class="btn" href="/admin/people/new">Add person</a>
</div>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($rows as $p): ?>
  <div class="card <?= $p['is_active'] ? '' : 'opacity-50' ?>">
    <section class="flex gap-4">
      <?php if ($p['photo']): ?><img src="/media/person/<?= e($p['photo']) ?>" alt="" class="h-20 w-16 shrink-0 rounded object-cover"><?php else: ?><div class="flex h-20 w-16 shrink-0 items-center justify-center rounded bg-muted text-xs text-muted-foreground">No photo</div><?php endif; ?>
      <div class="min-w-0"><p class="font-medium"><?= e($p['name']) ?></p><p class="text-sm text-muted-foreground"><?= e(mb_strimwidth((string) $p['summary'], 0, 90, '…')) ?></p>
      <a class="btn mt-2" data-variant="outline" data-size="sm" href="/admin/people/<?= (int) $p['id'] ?>">Edit</a></div>
    </section>
  </div>
<?php endforeach; ?>
</div>
