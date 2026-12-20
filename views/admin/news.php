<?php $title = 'News'; ?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
  <p class="text-sm text-muted-foreground">Posts on the খবর page. Drafts stay hidden until you tick "Show on the website".</p>
  <a class="btn" href="/admin/news/new">Add news</a>
</div>
<div class="card"><section class="p-0"><div class="overflow-x-auto"><table class="table">
  <thead><tr><th>Headline</th><th>Status</th><th>Date</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $n): ?>
    <tr class="<?= $n['is_published'] ? '' : 'opacity-70' ?>"><td class="font-medium"><?= e($n['title']) ?></td>
    <td><?php if ($n['is_published'] && strtotime((string) $n['published_at']) <= time()): ?><a class="badge" href="<?= e(news_path($n)) ?>" target="_blank">Live</a><?php elseif ($n['is_published']): ?><span class="badge" data-variant="outline">Scheduled</span><?php else: ?><span class="badge" data-variant="outline">Draft</span><?php endif; ?></td>
    <td class="text-sm text-muted-foreground whitespace-nowrap"><?= e(fmt_time($n['published_at'])) ?></td>
    <td class="text-right"><a class="btn" data-variant="outline" data-size="sm" href="/admin/news/<?= (int) $n['id'] ?>">Edit</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="4" class="text-muted-foreground">No news yet.</td></tr><?php endif; ?>
  </tbody>
</table></div></section></div>
