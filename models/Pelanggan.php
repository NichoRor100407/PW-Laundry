<?php
/**
 * Model pelanggan.
 *
 * Pemilik: Anggota 1.
 */

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Pelanggan extends Model
{
    protected string $table = 'pelanggan';
    protected string $primaryKey = 'id_pelanggan';

    /**
     * Cari berdasarkan nama atau nomor HP.
     *
     * @return array<int, array<string, mixed>>
     */
    public function cari(string $keyword): array
    {
        // TODO Anggota 1: prepared statement LIKE pada nama/no_hp.
        throw new LogicException('TODO Anggota 1: Pelanggan::cari()');
    }

    /**
     * Simpan pelanggan baru, kembalikan ID.
     */
    public function simpan(array $data): int
    {
        // TODO Anggota 1: INSERT nama, no_hp, alamat.
        throw new LogicException('TODO Anggota 1: Pelanggan::simpan()');
    }

    /**
     * Ubah data pelanggan.
     */
    public function ubah(int $id, array $data): bool
    {
        // TODO Anggota 1: UPDATE nama, no_hp, alamat.
        throw new LogicException('TODO Anggota 1: Pelanggan::ubah()');
    }

    /**
     * Hapus pelanggan.
     */
    public function hapus(int $id): bool
    {
        return $this->delete($id);
    }
}
