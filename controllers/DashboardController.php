<?php
/**
 * DashboardController
 *
 * Pemilik: Anggota 2.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/OrderLaundry.php';
require_once __DIR__ . '/../helpers/functions.php';

class DashboardController
{
    public function __construct(private OrderLaundry $order)
    {
    }

    /**
     * Siapkan data ringkasan untuk view dashboard.
     *
     * @return array{ringkasan: array<string, mixed>, tanggal: string}
     */
    public function index(): array
    {
        $tanggal = $this->normalisasiTanggal((string) ($_GET['tanggal'] ?? ''));

        return [
            'tanggal'   => $tanggal,
            'ringkasan' => $this->order->ringkasanDashboard($tanggal),
        ];
    }

    /**
     * Validasi tanggal filter; fallback ke hari ini.
     */
    private function normalisasiTanggal(string $tanggal): string
    {
        $tanggal = trim($tanggal);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);

        if ($date === false || $date->format('Y-m-d') !== $tanggal) {
            return date('Y-m-d');
        }

        return $tanggal;
    }
}
