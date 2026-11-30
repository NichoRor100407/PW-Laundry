<?php
/**
 * OrderController
 *
 * Pemilik: Anggota 2.
 * Menangani pembuatan order, perhitungan total, nota, dan detail order.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/OrderLaundry.php';
require_once __DIR__ . '/../models/Pelanggan.php';
require_once __DIR__ . '/../models/PaketLayanan.php';

class OrderController
{
    public function __construct(
        private OrderLaundry $order,
        private Pelanggan $pelanggan,
        private PaketLayanan $paket
    ) {
    }

    public function index(): void
    {
        // TODO Anggota 2: filter status/keyword, kirim $orderList.
        throw new LogicException('TODO Anggota 2: OrderController::index()');
    }

    public function create(): void
    {
        // TODO Anggota 2: kirim $pelangganList, $paketList, $errors, $old.
        throw new LogicException('TODO Anggota 2: OrderController::create()');
    }

    public function store(): void
    {
        // TODO Anggota 2:
        // 1. verify_csrf()
        // 2. validasi pelanggan, paket aktif, kuantitas sesuai jenis
        // 3. hitung total server-side
        // 4. generate nomor nota dalam transaksi
        // 5. simpan, redirect ke nota
        throw new LogicException('TODO Anggota 2: OrderController::store()');
    }

    public function detail(): void
    {
        // TODO Anggota 2: ambil order + statusFlow, kirim ke view.
        throw new LogicException('TODO Anggota 2: OrderController::detail()');
    }

    public function nota(): void
    {
        // TODO Anggota 2: cari berdasarkan nomor nota, render view cetak.
        throw new LogicException('TODO Anggota 2: OrderController::nota()');
    }

    /**
     * Format nomor nota: LDR-YYYYMMDD-XXXX.
     */
    private function buatNomorNota(): string
    {
        // TODO Anggota 2: sequence harian + transaksi + retry.
        throw new LogicException('TODO Anggota 2: OrderController::buatNomorNota()');
    }
}
