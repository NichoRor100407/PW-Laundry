<?php
/**
 * PelangganController
 *
 * Pemilik: Anggota 2.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/Pelanggan.php';

class PelangganController
{
    public function __construct(private Pelanggan $pelanggan)
    {
    }

    public function index(): void
    {
        // TODO Anggota 2: daftar + pencarian pelanggan.
        throw new LogicException('TODO Anggota 2: PelangganController::index()');
    }

    public function form(): void
    {
        // TODO Anggota 2: siapkan data untuk mode tambah/ubah.
        throw new LogicException('TODO Anggota 2: PelangganController::form()');
    }

    public function simpan(): void
    {
        // TODO Anggota 2: validasi + simpan + redirect.
        throw new LogicException('TODO Anggota 2: PelangganController::simpan()');
    }

    public function ubah(): void
    {
        // TODO Anggota 2: validasi + ubah + redirect.
        throw new LogicException('TODO Anggota 2: PelangganController::ubah()');
    }

    public function hapus(): void
    {
        // TODO Anggota 2: hapus via POST + CSRF.
        throw new LogicException('TODO Anggota 2: PelangganController::hapus()');
    }
}
