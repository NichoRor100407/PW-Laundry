<?php
/**
 * PaketController
 *
 * Pemilik: Anggota 2.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/PaketLayanan.php';

class PaketController
{
    public function __construct(private PaketLayanan $paket)
    {
    }

    public function index(): void
    {
        // TODO Anggota 2: daftar semua paket.
        throw new LogicException('TODO Anggota 2: PaketController::index()');
    }

    public function form(): void
    {
        // TODO Anggota 2: siapkan data untuk mode tambah/ubah.
        throw new LogicException('TODO Anggota 2: PaketController::form()');
    }

    public function simpan(): void
    {
        // TODO Anggota 2: validasi + simpan + redirect.
        throw new LogicException('TODO Anggota 2: PaketController::simpan()');
    }

    public function ubah(): void
    {
        // TODO Anggota 2: validasi + ubah + redirect.
        throw new LogicException('TODO Anggota 2: PaketController::ubah()');
    }

    public function setAktif(): void
    {
        // TODO Anggota 2: toggle aktif via POST + CSRF.
        throw new LogicException('TODO Anggota 2: PaketController::setAktif()');
    }
}
