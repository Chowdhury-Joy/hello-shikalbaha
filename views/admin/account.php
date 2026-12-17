<?php $title = 'My password'; ?>
<div class="card max-w-md"><section>
  <form method="post" class="grid gap-4"><?= csrf_field() ?>
    <div class="grid gap-2"><label class="label" for="cp">Current password</label><input class="input" id="cp" name="current_password" type="password" autocomplete="current-password" required></div>
    <div class="grid gap-2"><label class="label" for="np">New password (10+ characters)</label><input class="input" id="np" name="new_password" type="password" minlength="10" autocomplete="new-password" required></div>
    <div class="grid gap-2"><label class="label" for="np2">New password again</label><input class="input" id="np2" name="new_password2" type="password" minlength="10" autocomplete="new-password" required></div>
    <div><button class="btn" type="submit">Change password</button></div>
  </form>
</section></div>
