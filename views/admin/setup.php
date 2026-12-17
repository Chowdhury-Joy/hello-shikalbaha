<?php $title = 'First admin'; ?>
<div class="card">
  <header><h2>Create the first admin</h2><p>This page works only until the first admin exists.</p></header>
  <section>
    <?php if ($error): ?><div class="alert mb-4" data-variant="destructive"><h2><?= e($error) ?></h2></div><?php endif; ?>
    <form method="post" action="/admin/setup" class="grid gap-4">
      <?= csrf_field() ?>
      <div class="grid gap-2"><label class="label" for="token">Setup code</label><input class="input" id="token" name="token" type="password" autocomplete="off" required><p class="text-muted-foreground text-xs">The setup_token in config/config.php on the server. The deploy script prints it.</p></div>
      <div class="grid gap-2"><label class="label" for="name">Your name</label><input class="input" id="name" name="name" required></div>
      <div class="grid gap-2"><label class="label" for="email">Email</label><input class="input" id="email" name="email" type="email" autocomplete="username" required></div>
      <div class="grid gap-2"><label class="label" for="password">Password (10+ characters)</label><input class="input" id="password" name="password" type="password" minlength="10" autocomplete="new-password" required></div>
      <button class="btn w-full" type="submit">Create admin</button>
    </form>
  </section>
</div>
