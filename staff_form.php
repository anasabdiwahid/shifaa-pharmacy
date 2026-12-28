<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/staff.php';

$id = get_int('id');
require_permission($id ? 'edit_staff' : 'add_staff');
$u = [];
if ($id) {
    try {
        $u = editable_staff($id);
    } catch (UserError $ex) {
        flash('danger', $ex->getMessage());
        redirect('staff.php');
    }
}

if (is_post()) {
    run_actions(['save' => function () use ($id, $u) {
        $data = ['full_name' => in_text('full_name', 'Full Name', 120, true), 'email' => in_email('email', 'Email', true), 'phone' => in_text('phone', 'Phone Number', 30), 'username' => mb_strtolower(in_text('username', 'Username', 60, true)), 'position' => in_text('position', 'Position', 80, true)];
        if (!preg_match('/^[a-z0-9._-]{3,}$/', $data['username'])) {
            throw new UserError('Username needs at least 3 characters: letters, numbers, dots, dashes or underscores.');
        }
        foreach (['email' => 'email address', 'username' => 'username'] as $k => $label) {
            if (val("SELECT 1 FROM users WHERE $k=? AND id<>?", [$data[$k], $id])) {
                throw new UserError("That $label already belongs to another account.");
            }
        }
        if (is_admin()) {
            $data['status'] = in_choice('status', 'Account Status', ['active', 'inactive']);
        }
        if (!$id) {
            $data['password_hash'] = check_new_password((string) ($_POST['password'] ?? ''), (string) ($_POST['password_confirm'] ?? ''));
        }
        return transaction(function () use ($id, $u, $data) {
            if ($id) {
                q('UPDATE users SET ' . implode('=?, ', array_keys($data)) . '=? WHERE id=?', [...array_values($data), $id]);
                if (($data['status'] ?? '') === 'inactive') {
                    q('DELETE FROM remember_tokens WHERE user_id=?', [$id]);
                }
                $user = $id;
            } else {
                q('INSERT INTO users (' . implode(',', array_keys($data)) . ') VALUES (' . rtrim(str_repeat('?,', count($data)), ',') . ')', array_values($data));
                $user = (int) db()->lastInsertId();
            }
            log_activity('Staff', $id ? 'Edited staff' : 'Added staff', $data['full_name']);
            if (can('manage_permissions')) {
                save_permissions($user);
            }
            return ["{$data['full_name']} was " . ($id ? 'updated.' : 'added and can now sign in.'), can('view_staff') ? 'staff.php' : 'staff_form.php'];
        });
    }]);
}

$v = fn(string $k, string $d = '') => old($k, $u[$k] ?? $d);
$selected = old_input()['permissions'] ?? ($id ? array_column(rows('SELECT permission_key FROM user_permissions WHERE user_id=?', [$id]), 'permission_key') : []);
layout_header($id ? 'Edit staff' : 'Add staff', 'staff', $id ? $u['full_name'] : 'Create a personal login and choose exactly what it can do', can('view_staff') ? '<a class="btn btn-light" href="staff.php"><i class="fa-solid fa-arrow-left"></i> All staff</a>' : '');
?>
<form class="card card-pad" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="save">
  <h2 class="form-section">Account</h2>
  <div class="row g-3">
    <?= field('full_name', 'Full Name', 'required maxlength="120" autofocus', 'text', $v('full_name')) ?><?= field('position', 'Position', 'required maxlength="80" placeholder="For example, Pharmacist"', 'text', $v('position')) ?>
    <?= field('email', 'Email', 'required maxlength="190"', 'email', $v('email'), 'col-md-6', 'Used to sign in') ?><?= field('phone', 'Phone Number', 'maxlength="30"', 'tel', $v('phone')) ?>
    <?= field('username', 'Username', 'required minlength="3" maxlength="60" autocomplete="off"', 'text', $v('username')) ?>
    <?= is_admin() ? select_field('status', 'Account Status', ['active' => 'Active', 'inactive' => 'Inactive'], $v('status', 'active')) : '' ?>
    <?php if (!$id): ?><?= field('password', 'Password', 'required minlength="6" maxlength="72" autocomplete="new-password"', 'password', '', 'col-md-6', 'At least 6 characters, with letters') ?><?= field('password_confirm', 'Confirm Password', 'required minlength="6" maxlength="72" autocomplete="new-password"', 'password') ?><?php endif ?>
  </div>
  <?php if (can('manage_permissions')): ?>
  <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mt-4 mb-3"><h2 class="form-section m-0">Assigned permissions</h2><div><?= role_template_select() ?></div></div>
  <?= permission_grid((array) $selected, grantable_permissions()) ?>
  <?php elseif (!$id): ?><p class="text-secondary mt-4 mb-0">This account starts with no permissions. An administrator can assign them.</p><?php endif ?>
  <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><?= $id ? 'Save changes' : 'Add staff' ?></button><a class="btn btn-light" href="<?= can('view_staff') ? 'staff.php' : 'index.php' ?>">Cancel</a></div>
</form>
<?php layout_footer();
