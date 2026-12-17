<?php $title = 'Stories'; ?>
<div class="mb-4 flex flex-wrap gap-2">
  <?php foreach (['inbox' => 'Inbox', 'archived' => 'Archived', 'all' => 'All'] as $k => $label): ?>
  <a href="/admin/stories?status=<?= $k ?>" class="btn" data-size="sm" data-variant="<?= $status === $k ? 'primary' : 'outline' ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</div>
<?php if (!$rows): ?><div class="card"><section><p class="text-sm text-muted-foreground">Nothing here.</p></section></div><?php endif; ?>
<div class="grid gap-4">
<?php foreach ($rows as $s): ?>
  <div class="card">
    <header>
      <h2 class="flex flex-wrap items-center gap-2"><?= e($s['name'] ?: 'No name') ?>
        <?php if ($s['status'] === 'new'): ?><span class="badge" data-variant="primary">New</span><?php endif; ?>
        <span class="badge" data-variant="outline"><?= $s['source'] === 'story' ? 'Contact page' : 'Home page quick form' ?></span></h2>
      <p><?= e($s['contact']) ?> · <?= e(fmt_time($s['created_at'])) ?></p>
    </header>
    <section class="grid gap-3">
      <p class="whitespace-pre-line"><?= $s['message'] !== null && $s['message'] !== '' ? e($s['message']) : '<span class="text-muted-foreground">Only left a contact. Get in touch to hear the story.</span>' ?></p>
      <form method="post" action="/admin/stories/<?= (int) $s['id'] ?>" class="grid gap-2">
        <?= csrf_field() ?><input type="hidden" name="back" value="<?= e($status) ?>">
        <textarea class="textarea" name="admin_note" rows="2" placeholder="Private note"><?= e($s['admin_note']) ?></textarea>
        <div class="flex flex-wrap gap-2">
          <button class="btn" data-size="sm" name="status" value="<?= e($s['status'] === 'new' ? 'read' : $s['status']) ?>" type="submit"><?= $s['status'] === 'new' ? 'Mark read and save' : 'Save note' ?></button>
          <?php if ($s['status'] !== 'archived'): ?><button class="btn" data-size="sm" data-variant="outline" name="status" value="archived" type="submit">Archive</button><?php else: ?><button class="btn" data-size="sm" data-variant="outline" name="status" value="read" type="submit">Back to inbox</button><?php endif; ?>
        </div>
      </form>
<?php if (can('delete')): ?>      <form method="post" action="/admin/stories/<?= (int) $s['id'] ?>/delete" onsubmit="return confirm('Delete this story for good?')"><?= csrf_field() ?><button class="btn" data-size="sm" data-variant="ghost" type="submit">Delete</button></form><?php endif; ?>
    </section>
  </div>
<?php endforeach; ?>
</div>
