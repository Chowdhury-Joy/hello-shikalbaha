<?php $title = $p['id'] ? 'Edit person' : 'Add person'; ?>
<p class="mb-4"><a class="btn" data-variant="ghost" data-size="sm" href="/admin/people">← All people</a></p>
<div class="card max-w-2xl"><section>
  <form method="post" enctype="multipart/form-data" class="grid gap-4">
    <?= csrf_field() ?>
    <div class="grid gap-2"><label class="label" for="name">Name (Bangla)</label><input class="input" id="name" name="name" value="<?= e($p['name']) ?>" required></div>
    <div class="grid gap-2"><label class="label" for="summary">Short text</label><textarea class="textarea" id="summary" name="summary" rows="4"><?= e($p['summary']) ?></textarea></div>
    <div class="grid gap-2"><label class="label" for="photo">Photo (portrait works best)</label>
      <?php if ($p['photo']): ?><img src="/media/person/<?= e($p['photo']) ?>" alt="" class="h-32 w-24 rounded object-cover"><label class="label gap-2 font-normal"><input type="checkbox" class="input" name="remove_photo" value="1"> Remove photo</label><?php endif; ?>
      <input class="input" type="file" id="photo" name="photo" accept="image/*"></div>
    <div class="grid gap-2 sm:w-40"><label class="label" for="sort_order">Order</label><input class="input" id="sort_order" name="sort_order" type="number" value="<?= (int) $p['sort_order'] ?>"></div>
    <label class="label gap-2"><input type="checkbox" class="input" name="is_active" value="1"<?= $p['is_active'] ? ' checked' : '' ?>> Show on the website</label>
    <div><button class="btn" type="submit">Save</button></div>
  </form>
  <?php if ($p['id']): ?>
<?php if (can('delete')): ?>  <form method="post" action="/admin/people/<?= (int) $p['id'] ?>/delete" class="mt-6" onsubmit="return confirm('Delete this person and their photo?')"><?= csrf_field() ?><button class="btn" data-variant="destructive" data-size="sm" type="submit">Delete</button></form><?php endif; ?>
  <?php endif; ?>
</section></div>
