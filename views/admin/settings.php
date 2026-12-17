<?php $title = 'Settings'; ?>
<div class="card max-w-2xl">
  <header><h2>Website settings</h2><p>Contact details in the footer and on the contact page, the WhatsApp button and the credit banner.</p></header>
  <section>
    <form method="post" class="grid gap-5">
      <?= csrf_field() ?>
      <?php foreach ($fields as $k => [$label, $help]): ?>
      <div class="grid gap-2"><label class="label" for="<?= $k ?>"><?= e($label) ?></label><input class="input" id="<?= $k ?>" name="<?= $k ?>" value="<?= e($values[$k]) ?>"><p class="text-xs text-muted-foreground"><?= e($help) ?></p></div>
      <?php endforeach; ?>
      <div><button class="btn" type="submit">Save settings</button></div>
    </form>
  </section>
</div>
