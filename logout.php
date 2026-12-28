<?php
require __DIR__ . '/includes/bootstrap.php';
if (is_post() && csrf_valid((string) ($_POST['_csrf'] ?? ''))) {
    logout();
}
redirect('index.php');
