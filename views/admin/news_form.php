<?php $title = $n['id'] ? 'Edit news' : 'Add news'; $dt = $n['published_at'] ? date('Y-m-d\TH:i', strtotime((string) $n['published_at'])) : ''; ?>
<p class="mb-4"><a class="btn" data-variant="ghost" data-size="sm" href="/admin/news">← All news</a></p>
<div class="card max-w-3xl"><section>
  <form method="post" enctype="multipart/form-data" class="grid gap-4">
    <?= csrf_field() ?>
    <div class="grid gap-2"><label class="label" for="title">Headline (Bangla)</label><input class="input" id="title" name="title" maxlength="255" value="<?= e($n['title']) ?>" required><p class="text-xs text-muted-foreground">Name the place and what happened, e.g. "শিকলবাহা ক্রসিংয়ে নতুন ফুটওভারব্রিজ চালু". This is also the Google title.</p></div>
    <div class="grid gap-2"><label class="label" for="summary">Short summary</label><textarea class="textarea" id="summary" name="summary" rows="2" maxlength="500"><?= e($n['summary']) ?></textarea><p class="text-xs text-muted-foreground">One or two sentences. Shown on the news list and in Google results.</p></div>
    <div class="grid gap-2"><label class="label" for="body">Full text</label><textarea class="textarea" id="body" name="body" rows="14"><?= e($n['body']) ?></textarea><p class="text-xs text-muted-foreground">Leave an empty line between paragraphs. Only publish what you have checked.</p></div>
    <div class="grid gap-2"><label class="label" for="photo">Photo</label>
      <?php if ($n['photo']): ?><img src="/media/news/<?= e($n['photo']) ?>" alt="" class="h-32 rounded object-cover"><label class="label gap-2 font-normal"><input type="checkbox" class="input" name="remove_photo" value="1"> Remove photo</label><?php endif; ?>
      <input class="input" type="file" id="photo" name="photo" accept="image/*"></div>
    <div class="grid gap-2"><label class="label" for="photo_alt">Photo caption</label><input class="input" id="photo_alt" name="photo_alt" maxlength="255" value="<?= e($n['photo_alt']) ?>"><p class="text-xs text-muted-foreground">What and where the photo shows, in Bangla. Helps blind readers and Google Images.</p></div>
    <div class="grid gap-4 sm:grid-cols-2">
      <div class="grid gap-2"><label class="label" for="slug">English address (optional)</label><input class="input font-mono" id="slug" name="slug" maxlength="120" value="<?= e($n['slug']) ?>" placeholder="e.g. new-footbridge"><p class="text-xs text-muted-foreground">Letters, numbers and dashes. The address becomes /news/<?= $n['id'] ? (int) $n['id'] : 'ID' ?>-new-footbridge.</p></div>
      <div class="grid gap-2"><label class="label" for="published_at">Date</label><input class="input" type="datetime-local" id="published_at" name="published_at" value="<?= e($dt) ?>"><p class="text-xs text-muted-foreground">Empty = now, when you publish. A future date waits until then.</p></div>
    </div>
    <label class="label gap-2"><input type="checkbox" class="input" name="is_published" value="1"<?= $n['is_published'] ? ' checked' : '' ?>> Show on the website</label>
    <div class="flex flex-wrap gap-2"><button class="btn" type="submit">Save</button><?php if ($n['id'] && $n['is_published']): ?><a class="btn" data-variant="outline" href="<?= e(news_path($n)) ?>" target="_blank">Open on website</a><?php endif; ?></div>
  </form>
  <?php if ($n['id'] && can('delete')): ?>
  <form method="post" action="/admin/news/<?= (int) $n['id'] ?>/delete" class="mt-6" onsubmit="return confirm('Delete this news post and its photo?')"><?= csrf_field() ?><button class="btn" data-variant="destructive" data-size="sm" type="submit">Delete</button></form>
  <?php endif; ?>
</section></div>
