<?php $title = 'Admins'; ?>
<div class="grid gap-6">
  <div class="card"><header><h2>Admins</h2><p>Super-admins and client admins see everything, including alert phone numbers. Editors only edit content and cannot delete.</p></header>
    <section class="p-0"><table class="table"><thead><tr><th>Name</th><th>Role</th><th>Last sign-in</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $r):
        $canChange = (int) $r['id'] !== (int) $me['id'] && in_array($r['role'], $mine, true); ?>
      <tr class="<?= $r['is_active'] ? '' : 'opacity-50' ?>"><td><b><?= e($r['name']) ?></b><br><span class="text-muted-foreground text-sm"><?= e($r['email']) ?></span></td>
      <td><?php if ($canChange && count($mine) > 1): ?>
        <form method="post" class="flex gap-1"><?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
          <select class="select" name="role" aria-label="Role for <?= e($r['name']) ?>" onchange="this.form.submit()"><?php foreach ($mine as $k): ?><option value="<?= e($k) ?>"<?= $k === $r['role'] ? ' selected' : '' ?>><?= e(ADMIN_ROLES[$k]) ?></option><?php endforeach; ?></select>
        </form>
      <?php else: ?><span class="badge" data-variant="<?= $r['role'] === 'editor' ? 'outline' : 'secondary' ?>"><?= e(ADMIN_ROLES[$r['role']] ?? $r['role']) ?></span><?php endif; ?></td>
      <td class="text-sm text-muted-foreground"><?= e(fmt_time($r['last_login_at']) ?: 'Never') ?></td>
      <td class="text-right"><?php if ($canChange): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn" data-size="sm" data-variant="outline" type="submit"><?= $r['is_active'] ? 'Turn off' : 'Turn on' ?></button></form><?php elseif ((int) $r['id'] === (int) $me['id']): ?><span class="text-xs text-muted-foreground">You</span><?php endif; ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></section></div>
  <div class="card max-w-md"><header><h2>Add an account</h2><?php if ($mine === ['editor']): ?><p>You can add editors. Ask a super-admin for a client admin account.</p><?php endif; ?></header>
    <section><form method="post" class="grid gap-4"><?= csrf_field() ?><input type="hidden" name="action" value="add">
      <div class="grid gap-2"><label class="label" for="n">Name</label><input class="input" id="n" name="name" required></div>
      <div class="grid gap-2"><label class="label" for="em">Email</label><input class="input" id="em" name="email" type="email" required></div>
      <div class="grid gap-2"><label class="label" for="rl">Role</label><select class="select" id="rl" name="role"><?php foreach (array_reverse($mine) as $k): ?><option value="<?= e($k) ?>"><?= e(ADMIN_ROLES[$k]) ?></option><?php endforeach; ?></select></div>
      <div class="grid gap-2"><label class="label" for="pw">Password (10+ characters)</label><input class="input" id="pw" name="password" type="password" minlength="10" autocomplete="new-password" required></div>
      <div><button class="btn" type="submit">Add account</button></div>
    </form></section></div>
</div>
