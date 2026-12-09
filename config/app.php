<?php
/**
 * Konfigurasi aplikasi.
 *
 * File ini di-load paling awal oleh setiap entry file.
 * Jangan menaruh logika bisnis atau query di sini.
 */

declare(strict_types=1);

define('APP_NAME', 'RUNISI LAUNDRY');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_TIMEZONE', 'Asia/Jakarta');

date_default_timezone_set(APP_TIMEZONE);

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}

/*
 * BASE_URL dideteksi dari lokasi entry file.
 * Contoh: /PW-Laundry/index.php -> /PW-Laundry
 * Jika aplikasi di root domain -> string kosong.
 */
if (PHP_SAPI === 'cli') {
    define('BASE_URL', '');
} else {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    define('BASE_URL', rtrim($scriptDir, '/'));
}
