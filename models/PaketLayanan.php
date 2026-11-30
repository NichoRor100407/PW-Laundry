<?php
/**
 * Model paket layanan.
 *
 * Pemilik: Anggota 1.
 */

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class PaketLayanan extends Model
{
    protected string $table = 'paket_layanan';
    protected string $primaryKey = 'id_paket';

    /**
     * Semua paket, termasuk yang nonaktif.
     *
     * @return array<int, array<string, mixed>>
     */
    public function semua(): array
    {
        // TODO Anggota 1: SELECT * ORDER BY jenis, nama_paket.
        throw new LogicException('TODO Anggota 1: PaketLayanan::semua()');
    }

    /**
     * Paket yang aktif untuk form order.
     *
     * @return array<int, array<string, mixed>>
     */
    public function aktif(): array
    {
        // TODO Anggota 1: WHERE aktif = 1 ORDER BY jenis, nama_paket.
        throw new LogicException('TODO Anggota 1: PaketLayanan::aktif()');
    }

    /**
     * Simpan paket baru, kembalikan ID.
     */
    public function simpan(array $data): int
    {
        // TODO Anggota 1: INSERT nama_paket, jenis, harga, estimasi_hari, aktif.
        throw new LogicException('TODO Anggota 1: PaketLayanan::simpan()');
    }

    /**
     * Ubah paket.
     */
    public function ubah(int $id, array $data): bool
    {
        // TODO Anggota 1: UPDATE data paket.
        throw new LogicException('TODO Anggota 1: PaketLayanan::ubah()');
    }

    /**
     * Aktifkan / nonaktifkan paket.
     */
    public function setAktif(int $id, bool $aktif): bool
    {
        // TODO Anggota 1: UPDATE aktif = :aktif.
        throw new LogicException('TODO Anggota 1: PaketLayanan::setAktif()');
    }
}
