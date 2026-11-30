<?php
/**
 * StatusController
 *
 * Pemilik: Anggota 2.
 * Pencarian status publik dan pembaruan tahapan cucian.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/OrderLaundry.php';

class StatusController
{
    public function __construct(private OrderLaundry $order)
    {
    }

    /**
     * Form publik + hasil pencarian nomor nota.
     */
    public function cek(): void
    {
        // TODO Anggota 2:
        // - ambil ?nomor_nota=
        // - trim + uppercase
        // - cari exact match
        // - kirim $order atau $errors ke view
        throw new LogicException('TODO Anggota 2: StatusController::cek()');
    }

    /**
     * Perbarui status cucian (POST).
     */
    public function perbarui(): void
    {
        // TODO Anggota 2:
        // - verify_csrf()
        // - validasi status enum
        // - isi tanggal_selesai saat status 'diambil'
        // - flash + redirect
        throw new LogicException('TODO Anggota 2: StatusController::perbarui()');
    }
}
