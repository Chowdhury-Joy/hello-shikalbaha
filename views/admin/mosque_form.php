<?php $title = $m['id'] ? 'Edit mosque' : 'Add mosque';
$rows = $contacts;
while (count($rows) < 3) { $rows[] = ['role' => '', 'name' => '', 'phone' => '', 'phone_note' => '']; } ?>
<p class="mb-4"><a class="btn" data-variant="ghost" data-size="sm" href="/admin/mosques">← All mosques</a></p>
<div class="card max-w-3xl">
  <section>
    <form method="post" class="grid gap-5">
      <?= csrf_field() ?>
      <div class="grid gap-4 sm:grid-cols-[1fr_8rem_8rem]">
        <div class="grid gap-2"><label class="label" for="name">Mosque name (Bangla)</label><input class="input" id="name" name="name" value="<?= e($m['name']) ?>" required></div>
        <div class="grid gap-2"><label class="label" for="ward">Ward</label><input class="input" id="ward" name="ward" type="number" min="1" max="20" value="<?= (int) $m['ward'] ?>" required></div>
        <div class="grid gap-2"><label class="label" for="sort_order">Order</label><input class="input" id="sort_order" name="sort_order" type="number" value="<?= (int) $m['sort_order'] ?>"></div>
      </div>
      <fieldset class="grid gap-3">
        <legend class="label mb-2">খতিব, ইমাম and others (leave a row empty to skip it)</legend>
        <datalist id="roles"><option value="খতিব"><option value="ইমাম"><option value="পেশ ইমাম"><option value="মুয়াজ্জিন"></datalist>
        <?php foreach ($rows as $c): ?>
        <div class="grid gap-2 sm:grid-cols-[8rem_1fr_10rem_10rem]">
          <input class="input" name="c_role[]" list="roles" value="<?= e($c['role']) ?>" placeholder="Role" aria-label="Role">
          <input class="input" name="c_name[]" value="<?= e($c['name']) ?>" placeholder="Name" aria-label="Name">
          <input class="input" name="c_phone[]" value="<?= e($c['phone']) ?>" placeholder="Phone 01XXXXXXXXX" aria-label="Phone">
          <input class="input" name="c_note[]" value="<?= e($c['phone_note']) ?>" placeholder="Note, e.g. (ছেলের নম্বর)" aria-label="Phone note">
        </div>
        <?php endforeach; ?>
      </fieldset>
      <label class="label gap-2"><input type="checkbox" class="input" name="is_active" value="1"<?= $m['is_active'] ? ' checked' : '' ?>> Show on the website</label>
      <div><button class="btn" type="submit">Save mosque</button></div>
    </form>
    <?php if ($m['id']): ?>
<?php if (can('delete')): ?>    <form method="post" action="/admin/mosques/<?= (int) $m['id'] ?>/delete" class="mt-6" onsubmit="return confirm('Delete this mosque?')"><?= csrf_field() ?><button class="btn" data-variant="destructive" data-size="sm" type="submit">Delete mosque</button></form><?php endif; ?>
    <?php endif; ?>
  </section>
</div>
