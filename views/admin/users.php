<?php $title = 'Admins'; ?>
<div class="grid gap-6 lg:grid-cols-2">
  <div class="card"><header><h2>Admins</h2><p>Everyone here can see all submissions, including phone numbers.</p></header>
    <section class="p-0"><table class="table"><thead><tr><th>Name</th><th>Last sign-in</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
      <tr class="<?= $r['is_active'] ? '' : 'opacity-50' ?>"><td><b><?= e($r['name']) ?></b><br><span class="text-muted-foreground text-sm"><?= e($r['email']) ?></span></td><td class="text-sm text-muted-foreground"><?= e(fmt_time($r['last_login_at']) ?: 'Never') ?></td>
      <td class="text-right"><?php if ((int) $r['id'] !== (int) $me['id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn" data-size="sm" data-variant="outline" type="submit"><?= $r['is_active'] ? 'Turn off' : 'Turn on' ?></button></form><?php else: ?><span class="text-xs text-muted-foreground">You</span><?php endif; ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></section></div>
  <div class="card"><header><h2>Add an admin</h2></header>
    <section><form method="post" class="grid gap-4"><?= csrf_field() ?><input type="hidden" name="action" value="add">
      <div class="grid gap-2"><label class="label" for="n">Name</label><input class="input" id="n" name="name" required></div>
      <div class="grid gap-2"><label class="label" for="em">Email</label><input class="input" id="em" name="email" type="email" required></div>
      <div class="grid gap-2"><label class="label" for="pw">Password (10+ characters)</label><input class="input" id="pw" name="password" type="password" minlength="10" autocomplete="new-password" required></div>
      <div><button class="btn" type="submit">Add admin</button></div>
    </form></section></div>
</div>
