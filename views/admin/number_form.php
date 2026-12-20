<?php $title = $r['id'] ? 'Edit number' : 'Add number'; ?>
<p class="mb-4"><a class="btn" data-variant="ghost" data-size="sm" href="/admin/numbers">← All numbers</a></p>
<div class="card max-w-2xl"><section>
  <form method="post" class="grid gap-4">
    <?= csrf_field() ?>
    <div class="grid gap-2"><label class="label" for="name">Name (Bangla)</label><input class="input" id="name" name="name" maxlength="190" value="<?= e($r['name']) ?>" required placeholder="e.g. কর্ণফুলী থানা"></div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div class="grid gap-2"><label class="label" for="number">Number</label><input class="input font-mono" id="number" name="number" maxlength="30" value="<?= e($r['number']) ?>" required inputmode="tel" placeholder="01XXXXXXXXX or 999"></div>
      <div class="grid gap-2"><label class="label" for="group_name">Group</label><select class="select" id="group_name" name="group_name"><option value="local"<?= $r['group_name'] !== 'national' ? ' selected' : '' ?>>Local</option><option value="national"<?= $r['group_name'] === 'national' ? ' selected' : '' ?>>National hotline</option></select></div>
    </div>
    <div class="grid gap-2"><label class="label" for="note">Note (optional)</label><input class="input" id="note" name="note" maxlength="255" value="<?= e($r['note']) ?>" placeholder="e.g. ডিউটি অফিসার, ২৪ ঘণ্টা"></div>
    <div class="grid gap-2 sm:w-40"><label class="label" for="sort_order">Order</label><input class="input" id="sort_order" name="sort_order" type="number" value="<?= (int) $r['sort_order'] ?>"></div>
    <label class="label gap-2"><input type="checkbox" class="input" name="is_active" value="1"<?= $r['is_active'] ? ' checked' : '' ?>> Show on the website</label>
    <div><button class="btn" type="submit">Save number</button></div>
  </form>
  <?php if ($r['id'] && can('delete')): ?>
  <form method="post" action="/admin/numbers/<?= (int) $r['id'] ?>/delete" class="mt-6" onsubmit="return confirm('Delete this number?')"><?= csrf_field() ?><button class="btn" data-variant="destructive" data-size="sm" type="submit">Delete</button></form>
  <?php endif; ?>
</section></div>
