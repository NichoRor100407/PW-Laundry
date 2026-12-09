<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../models/User.php';

const AUTH_SESSION_KEY = 'auth_user';

/**
 * Data user yang sedang login (tanpa password hash).
 *
 * @return array{id: int, username: string, login_at: int}|null
 */
function auth_user(): ?array
{
    session_start_once();

    $user = $_SESSION[AUTH_SESSION_KEY] ?? null;

    return is_array($user) ? $user : null;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function auth_login(int $id, string $username): void
{
    session_start_once();
    session_regenerate_id(true);

    $_SESSION[AUTH_SESSION_KEY] = [
        'id'       => $id,
        'username' => $username,
        'login_at' => time(),
    ];
}

function auth_logout(): void
{
    session_start_once();

    unset($_SESSION[AUTH_SESSION_KEY]);
    session_regenerate_id(true);
}

/**
 * Lindungi halaman admin. Redirect ke login bila belum masuk.
 */
function require_login(): void
{
    if (auth_check()) {
        return;
    }

    flash('error', 'Silakan login terlebih dahulu.');
    redirect('login.php');
}

/**
 * Halaman login tidak perlu ditampilkan bila sudah masuk.
 */
function require_guest(): void
{
    if (auth_check()) {
        redirect('index.php');
    }
}
