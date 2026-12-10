<?php
/**
 * Helper global.
 *
 * Berisi fungsi kecil yang dipakai lintas controller/view.
 * Jangan menaruh query database di sini.
 */

declare(strict_types=1);

/**
 * Escape output HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * URL relatif terhadap BASE_URL.
 */
function url(string $path = ''): string
{
    $base = defined('BASE_URL') ? BASE_URL : '';

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return $base . '/' . ltrim($path, '/');
}

/**
 * URL aset (CSS/JS/gambar).
 */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Redirect lalu hentikan eksekusi.
 */
function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

/**
 * Format angka menjadi Rupiah.
 */
function rupiah(float|int|string|null $amount): string
{
    return 'Rp ' . number_format((float) ($amount ?? 0), 0, ',', '.');
}

/**
 * Mulai session sekali saja.
 */
function session_start_once(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Set atau ambil flash message.
 *
 * Set:  flash('success', 'Data disimpan.');
 * Get:  $pesan = flash('success');
 */
function flash(string $key, ?string $message = null): ?string
{
    session_start_once();

    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);

    return is_string($value) ? $value : null;
}

/**
 * Simpan input lama sebelum redirect karena validasi gagal.
 */
function set_old(array $data): void
{
    session_start_once();
    $_SESSION['_old'] = $data;
}

/**
 * Ambil input lama.
 */
function old(string $key, mixed $default = ''): mixed
{
    session_start_once();

    return $_SESSION['_old'][$key] ?? $default;
}

/**
 * Hapus input lama setelah form berhasil diproses.
 */
function clear_old(): void
{
    session_start_once();
    unset($_SESSION['_old']);
}

/**
 * Token CSRF untuk session saat ini.
 */
function csrf_token(): string
{
    session_start_once();

    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/**
 * Hidden input CSRF siap pakai di dalam <form>.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Validasi token CSRF pada request POST.
 */
function verify_csrf(): void
{
    session_start_once();

    $token = $_POST['_csrf'] ?? '';
    $sessionToken = $_SESSION['_csrf'] ?? '';

    if (!is_string($token) || $token === ''
        || !is_string($sessionToken) || $sessionToken === ''
        || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        exit('Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

/**
 * Alur status cucian berurutan.
 *
 * @return array<string, string>
 */
function status_flow(): array
{
    return [
        'menunggu'    => 'Menunggu',
        'dicuci'      => 'Dicuci',
        'dikeringkan' => 'Dikeringkan',
        'disetrika'   => 'Disetrika',
        'selesai'     => 'Selesai',
        'diambil'     => 'Diambil',
    ];
}

/**
 * Label status yang ramah dibaca.
 */
function status_label(string $status): string
{
    return status_flow()[$status] ?? ucfirst($status);
}

/**
 * Class CSS badge sesuai status.
 */
function status_badge_class(string $status): string
{
    return match ($status) {
        'menunggu'                => 'badge badge-warning',
        'dicuci',
        'dikeringkan',
        'disetrika'               => 'badge badge-info',
        'selesai'                 => 'badge badge-success',
        'diambil'                 => 'badge badge-neutral',
        default                   => 'badge',
    };
}
