<?php $title = 'Sign in'; ?>
<div class="card">
  <header><h2>Sign in</h2><p>Use your admin email and password.</p></header>
  <section>
    <?php if ($error): ?><div class="alert mb-4" data-variant="destructive"><h2><?= e($error) ?></h2></div><?php endif; ?>
    <form method="post" action="/admin/login" class="grid gap-4">
      <?= csrf_field() ?>
      <div class="grid gap-2"><label class="label" for="email">Email</label><input class="input" id="email" name="email" type="email" autocomplete="username" required autofocus></div>
      <div class="grid gap-2"><label class="label" for="password">Password</label><input class="input" id="password" name="password" type="password" autocomplete="current-password" required></div>
      <button class="btn w-full" type="submit">Sign in</button>
    </form>
  </section>
</div>
