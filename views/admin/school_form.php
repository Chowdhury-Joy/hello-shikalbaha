<?php $title = $s['id'] ? 'Edit school' : 'Add school'; ?>
<p class="mb-4"><a class="btn" data-variant="ghost" data-size="sm" href="/admin/schools">← All schools</a></p>
<div class="card max-w-2xl"><section>
  <form method="post" class="grid gap-4">
    <?= csrf_field() ?>
    <div class="grid gap-2"><label class="label" for="name">School name (Bangla)</label><input class="input" id="name" name="name" value="<?= e($s['name']) ?>" required></div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div class="grid gap-2"><label class="label" for="eiin">EIIN</label><input class="input" id="eiin" name="eiin" value="<?= e($s['eiin']) ?>" inputmode="numeric"></div>
      <div class="grid gap-2"><label class="label" for="sort_order">Order</label><input class="input" id="sort_order" name="sort_order" type="number" value="<?= (int) $s['sort_order'] ?>"></div>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div class="grid gap-2"><label class="label" for="detail_label">Second line label</label><input class="input" id="detail_label" name="detail_label" list="dl" value="<?= e($s['detail_label']) ?>"><datalist id="dl"><option value="অবস্থান"><option value="ধরণ"></datalist></div>
      <div class="grid gap-2"><label class="label" for="detail_value">Second line text</label><input class="input" id="detail_value" name="detail_value" value="<?= e($s['detail_value']) ?>"></div>
    </div>
    <label class="label gap-2"><input type="checkbox" class="input" name="is_active" value="1"<?= $s['is_active'] ? ' checked' : '' ?>> Show on the website</label>
    <div><button class="btn" type="submit">Save school</button></div>
  </form>
  <?php if ($s['id']): ?>
<?php if (can('delete')): ?>  <form method="post" action="/admin/schools/<?= (int) $s['id'] ?>/delete" class="mt-6" onsubmit="return confirm('Delete this school?')"><?= csrf_field() ?><button class="btn" data-variant="destructive" data-size="sm" type="submit">Delete school</button></form><?php endif; ?>
  <?php endif; ?>
</section></div>
