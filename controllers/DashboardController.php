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
     * @return array{ringkasan: array<string, mixed>}
     */
    public function index(): array
    {
        return [
            'ringkasan' => $this->order->ringkasanDashboard(),
        ];
    }
}
