<?php
/**
 * Form login pengelola.
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/controllers/AuthController.php';

require_guest();

$controller = new AuthController(new User());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->login();
}

$data = $controller->loginForm();

$errors = $data['errors'];
$old = $data['old'];
$pageTitle = 'Masuk';
$isPublic = true;

require __DIR__ . '/views/layouts/header.php';
require __DIR__ . '/views/auth/login.php';
require __DIR__ . '/views/layouts/footer.php';
