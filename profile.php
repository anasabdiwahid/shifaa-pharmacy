<?php
require __DIR__ . '/includes/bootstrap.php';
$user = require_login();

if (is_post()) {
    run_actions([
        'details' => function () use ($user) {
            $name = in_text('full_name', 'Full Name', 120, true);
            $phone = in_text('phone', 'Phone Number', 30);
            // Staff sign-in emails are managed by the administrator, who can change only their own here.
            $email = $user['is_admin'] ? in_email('email', 'Email', true) : $user['email'];
            q('UPDATE users SET full_name=?, phone=?, email=? WHERE id=?', [$name, $phone, $email, $user['id']]);
            log_activity('Account', 'Updated own profile');
            return 'Your profile was updated.';
        },
        'password' => function () use ($user) {
            if (!password_verify((string) ($_POST['current_password'] ?? ''), $user['password_hash'])) {
                throw new UserError('Your current password is incorrect.');
            }
            $new = (string) ($_POST['password'] ?? '');
            $hash = check_new_password($new, (string) ($_POST['password_confirm'] ?? ''));
            set_password((int) $user['id'], $hash);
            $_SESSION['pw_mark'] = password_mark(['password_hash' => $hash]);
            unset($_SESSION['weak_password']);
            log_activity('Account', 'Changed own password');
            return 'Your password was changed. Other devices were signed out.';
        },
    ]);
}
layout_header('My profile', '', $user['position']);
?>
<div class="two-col">
  <form class="card card-pad" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="details"><h2 class="form-section">Details</h2>
    <div class="row g-3"><?= field('full_name', 'Full Name', 'required maxlength="120"', 'text', old('full_name', $user['full_name']), 'col-12') ?><?= field('email', 'Email', $user['is_admin'] ? 'required maxlength="190"' : 'readonly', 'email', old('email', $user['email']), 'col-12', $user['is_admin'] ? 'Used to sign in' : 'Ask an administrator to change this') ?><?= field('phone', 'Phone Number', 'maxlength="30"', 'tel', old('phone', $user['phone']), 'col-12') ?></div><div class="mt-4"><button class="btn btn-primary">Save details</button></div></form>
  <form class="card card-pad" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="password"><h2 class="form-section">Password</h2>
    <div class="row g-3"><?= field('current_password', 'Current Password', 'required autocomplete="current-password"', 'password', '', 'col-12') ?><?= field('password', 'New Password', 'required minlength="6" maxlength="72" autocomplete="new-password"', 'password', '', 'col-12', 'At least 6 characters, with letters') ?><?= field('password_confirm', 'Confirm Password', 'required minlength="6" maxlength="72" autocomplete="new-password"', 'password', '', 'col-12') ?></div><div class="mt-4"><button class="btn btn-primary">Change password</button></div></form>
</div>
<?php layout_footer();
