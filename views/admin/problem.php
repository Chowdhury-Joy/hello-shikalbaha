<?php $title = 'Problem ' . problem_code((int) $p['id']); require __DIR__ . '/_status.php';
$v = substr(md5((string) $p['updated_at']), 0, 8); ?>
<p class="mb-4"><a class="btn" data-variant="ghost" data-size="sm" href="/admin/problems">← All problems</a></p>
<div class="grid gap-6 lg:grid-cols-5">
  <div class="card lg:col-span-3">
    <header><h2><?= e($p['place'] ?: 'No place given') ?></h2><p>Sent <?= e(fmt_time($p['created_at'])) ?> · <?= problem_badge($p['status']) ?></p></header>
    <section class="grid gap-4">
      <p class="whitespace-pre-line"><?= e($p['message']) ?></p>
      <dl class="grid grid-cols-[8rem_1fr] gap-x-4 gap-y-1 text-sm">
        <dt class="text-muted-foreground">Name</dt><dd><?= e($p['name'] ?: '—') ?></dd>
        <dt class="text-muted-foreground">Contact</dt><dd><?= e($p['contact']) ?></dd>
        <dt class="text-muted-foreground">Sent from</dt><dd><?= e($p['page'] ?: '—') ?></dd>
      </dl>
      <p class="text-xs text-muted-foreground">The sender's name and contact are never shown on the website.</p>
      <div class="grid gap-4 sm:grid-cols-2">
        <figure><figcaption class="mb-1 text-sm font-medium">Before</figcaption><?php if ($p['has_before']): ?><a href="/media/problem/<?= (int) $p['id'] ?>/before.jpg?v=<?= $v ?>" target="_blank"><img class="w-full rounded-md border" src="/media/problem/<?= (int) $p['id'] ?>/before.jpg?v=<?= $v ?>" alt="Before photo"></a><?php else: ?><p class="text-sm text-muted-foreground">No photo.</p><?php endif; ?></figure>
        <figure><figcaption class="mb-1 text-sm font-medium">After</figcaption><?php if ($p['has_after']): ?><a href="/media/problem/<?= (int) $p['id'] ?>/after.jpg?v=<?= $v ?>" target="_blank"><img class="w-full rounded-md border" src="/media/problem/<?= (int) $p['id'] ?>/after.jpg?v=<?= $v ?>" alt="After photo"></a><?php else: ?><p class="text-sm text-muted-foreground">Upload one when the problem is fixed.</p><?php endif; ?></figure>
      </div>
    </section>
  </div>
  <div class="card lg:col-span-2">
    <header><h2>Update</h2><p>To show it on the website: mark it Fixed, add the after photo and tick "Show on website".</p></header>
    <section>
      <form method="post" enctype="multipart/form-data" class="grid gap-4">
        <?= csrf_field() ?>
        <div class="grid gap-2"><label class="label" for="status">Status</label>
          <select class="select w-full" id="status" name="status"><?php foreach (PROBLEM_STATUSES as $k => $label): ?><option value="<?= $k ?>"<?= $p['status'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
        <div class="grid gap-2"><label class="label" for="after_photo">After photo</label><input class="input" type="file" id="after_photo" name="after_photo" accept="image/*">
          <?php if ($p['has_after']): ?><label class="label gap-2 font-normal"><input type="checkbox" class="input" name="remove_after" value="1"> Remove the current after photo</label><?php endif; ?></div>
        <div class="grid gap-2"><label class="label" for="public_title">Title on website (Bangla)</label><input class="input" id="public_title" name="public_title" value="<?= e($p['public_title']) ?>" placeholder="<?= e($p['place']) ?>"><p class="text-xs text-muted-foreground">Empty = the place the sender wrote.</p></div>
        <div class="grid gap-2"><label class="label" for="public_text">Text on website (Bangla)</label><textarea class="textarea" id="public_text" name="public_text" rows="3" placeholder="<?= e(mb_strimwidth((string) $p['message'], 0, 140, '…')) ?>"><?= e($p['public_text']) ?></textarea><p class="text-xs text-muted-foreground">Empty = the sender's own words. Edit out anything personal.</p></div>
        <label class="label gap-2"><input type="checkbox" class="input" name="is_public" value="1"<?= $p['is_public'] ? ' checked' : '' ?>> Show on website (before/after)</label>
        <div class="grid gap-2"><label class="label" for="admin_note">Private note</label><textarea class="textarea" id="admin_note" name="admin_note" rows="3"><?= e($p['admin_note']) ?></textarea></div>
        <button class="btn" type="submit">Save</button>
      </form>
<?php if (can('delete')): ?>      <form method="post" action="/admin/problems/<?= (int) $p['id'] ?>/delete" class="mt-6" onsubmit="return confirm('Delete this problem and its photos for good?')">
        <?= csrf_field() ?><button class="btn" data-variant="destructive" data-size="sm" type="submit">Delete problem</button>
      </form><?php endif; ?>
    </section>
  </div>
</div>
