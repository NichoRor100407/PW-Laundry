<?php
/**
 * Reset password pengguna yang sedang login.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/AuthController.php';

require_login();

$controller = new AuthController(new User());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->resetPassword();
}

$data = $controller->resetForm();

$errors = $data['errors'];
$old = $data['old'];
$pageTitle = 'Reset Password';

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/auth/reset-password.php';
require __DIR__ . '/views/layouts/footer.php';
