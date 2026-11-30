<?php
/**
 * DashboardController
 *
 * Pemilik: Anggota 2.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/OrderLaundry.php';

class DashboardController
{
    public function __construct(private OrderLaundry $order)
    {
    }

    /**
     * Siapkan $ringkasan lalu render dashboard.
     */
    public function index(): void
    {
        // TODO Anggota 2: ambil ringkasan, kirim ke view.
        throw new LogicException('TODO Anggota 2: DashboardController::index()');
    }
}
