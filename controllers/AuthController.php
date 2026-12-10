<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/auth.php';

class AuthController
{
    private const ERROR_KEY = 'auth_errors';

    public function __construct(private User $user)
    {
    }

    /**
     * @return array{errors: array<string, string>, old: array<string, mixed>}
     */
    public function loginForm(): array
    {
        return [
            'errors' => $this->takeErrors(),
            'old'    => $this->takeOld(),
        ];
    }

    public function login(): never
    {
        verify_csrf();

        $username = mb_strtolower(trim((string) ($_POST['username'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        if ($username === '') {
            $errors['username'] = 'Username wajib diisi.';
        } elseif (preg_match('/^[a-z0-9._-]{3,50}$/', $username) !== 1) {
            $errors['username'] = 'Username tidak valid.';
        }

        if ($password === '') {
            $errors['password'] = 'Password wajib diisi.';
        }

        if ($errors !== []) {
            $this->fail($errors, $username);
        }

        $user = $this->user->verifikasi($username, $password);

        if ($user === null) {
            $this->fail(['login' => 'Username atau password salah.'], $username);
        }

        auth_login((int) $user['id_user'], (string) $user['username']);

        $this->clearErrors();
        clear_old();
        flash('success', 'Selamat datang, ' . $user['username'] . '.');
        redirect('index.php');
    }

    public function logout(): never
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php');
        }

        verify_csrf();
        auth_logout();
        flash('success', 'Anda telah keluar.');
        redirect('login.php');
    }

    /**
     * @return array{errors: array<string, string>, old: array<string, mixed>}
     */
    public function resetForm(): array
    {
        return [
            'errors' => $this->takeErrors(),
            'old'    => $this->takeOld(),
        ];
    }

    public function resetPassword(): never
    {
        require_login();
        verify_csrf();

        $currentUser = auth_user();

        if ($currentUser === null) {
            redirect('login.php');
        }

        $record = $this->user->find((int) $currentUser['id']);

        if ($record === null) {
            auth_logout();
            flash('error', 'Akun tidak ditemukan. Silakan login kembali.');
            redirect('login.php');
        }

        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        if ($current === '') {
            $errors['current_password'] = 'Password saat ini wajib diisi.';
        } elseif (!password_verify($current, (string) $record['password_hash'])) {
            $errors['current_password'] = 'Password saat ini salah.';
        }

        if ($new === '') {
            $errors['new_password'] = 'Password baru wajib diisi.';
        } elseif (mb_strlen($new) < 8) {
            $errors['new_password'] = 'Password baru minimal 8 karakter.';
        } elseif (strlen($new) > 72) {
            $errors['new_password'] = 'Password baru maksimal 72 karakter.';
        } elseif ($new !== $confirm) {
            $errors['confirm_password'] = 'Konfirmasi password tidak sama.';
        } elseif ($current !== '' && $current === $new) {
            $errors['new_password'] = 'Password baru harus berbeda dari password saat ini.';
        }

        if ($errors !== []) {
            $this->setErrors($errors);
            redirect('reset-password.php');
        }

        try {
            $this->user->ubahPassword((int) $record['id_user'], $new);
        } catch (PDOException $exception) {
            error_log('Gagal mengubah password: ' . $exception->getMessage());
            $this->setErrors(['umum' => 'Password gagal diubah. Silakan coba lagi.']);
            redirect('reset-password.php');
        }

        session_start_once();
        session_regenerate_id(true);

        $this->clearErrors();
        flash('success', 'Password berhasil direset. Gunakan password baru saat login berikutnya.');
        redirect('index.php');
    }

    /**
     * @param array<string, string> $errors
     */
    private function fail(array $errors, string $username): never
    {
        $this->setErrors($errors);
        set_old(['username' => $username]);
        redirect('login.php');
    }

    /**
     * @param array<string, string> $errors
     */
    private function setErrors(array $errors): void
    {
        session_start_once();
        $_SESSION[self::ERROR_KEY] = $errors;
    }

    /**
     * @return array<string, string>
     */
    private function takeErrors(): array
    {
        session_start_once();

        $errors = $_SESSION[self::ERROR_KEY] ?? [];
        unset($_SESSION[self::ERROR_KEY]);

        return is_array($errors) ? $errors : [];
    }

    private function clearErrors(): void
    {
        session_start_once();
        unset($_SESSION[self::ERROR_KEY]);
    }

    /**
     * @return array<string, mixed>
     */
    private function takeOld(): array
    {
        session_start_once();

        $old = $_SESSION['_old'] ?? [];
        unset($_SESSION['_old']);

        return is_array($old) ? $old : [];
    }
}
