<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/auth_frame.php';

if (current_user()) {
    redirect(home_url());
}
if (is_post()) {
    run_actions(['login' => function () {
        $email = in_email('email', 'Email', true);
        $password = (string) ($_POST['password'] ?? '');
        if ($password === '') {
            throw new UserError('Password is required.');
        }
        attempt_login($email, $password, isset($_POST['remember']));
        $to = $_SESSION['intended'] ?? 'index.php';
        unset($_SESSION['intended']);
        redirect($to);
    }]);
}
html_head('Sign in');
?>
<body class="auth">
<?= theme_button('auth-theme') ?>
<?php auth_open() ?>
  <form method="post">
    <h1>Hello!</h1>
    <p class="auth-lead">Sign in to your pharmacy account</p>
    <?php show_flash() ?>
    <?= csrf_field() ?><input type="hidden" name="action" value="login">
    <div class="input-icon"><i class="fa-solid fa-envelope-open"></i><input class="form-control" type="email" name="email" value="<?= e(old('email')) ?>" placeholder="Email" aria-label="Email" autocomplete="username" required autofocus></div>
    <div class="input-icon password-wrap"><i class="fa-solid fa-lock"></i><input class="form-control" type="password" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password" required><button type="button" data-toggle-password aria-label="Show password"><i class="fa-solid fa-eye"></i></button></div>
    <label class="form-check auth-remember"><input class="form-check-input" type="checkbox" name="remember" value="1"><span>Remember me</span></label>
    <button class="btn btn-primary">Sign in</button>
    <p class="auth-help">Forgot your password? Ask your administrator to reset it.</p>
  </form>
<?php auth_close('Welcome back!', 'Your pharmacy’s medicines, sales and laboratory in one place.') ?>
<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body></html>
