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
     * Jika keyword kosong, kembalikan semua pelanggan.
     *
     * @return array<int, array<string, mixed>>
     */
    public function cari(string $keyword): array
    {
        $keyword = trim($keyword);

        if ($keyword === '') {
            return $this->all('nama ASC');
        }

        $sql = 'SELECT * FROM pelanggan
                WHERE nama LIKE :keyword_nama OR no_hp LIKE :keyword_hp
                ORDER BY nama ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'keyword_nama' => '%' . $keyword . '%',
            'keyword_hp'   => '%' . $keyword . '%',
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Simpan pelanggan baru, kembalikan ID.
     */
    public function simpan(array $data): int
    {
        $sql = 'INSERT INTO pelanggan (nama, no_hp, alamat)
                VALUES (:nama, :no_hp, :alamat)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nama'   => trim((string) ($data['nama'] ?? '')),
            'no_hp'  => trim((string) ($data['no_hp'] ?? '')),
            'alamat' => $this->nullableString($data['alamat'] ?? null),
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Ubah data pelanggan.
     */
    public function ubah(int $id, array $data): bool
    {
        $sql = 'UPDATE pelanggan
                SET nama = :nama,
                    no_hp = :no_hp,
                    alamat = :alamat
                WHERE id_pelanggan = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id'     => $id,
            'nama'   => trim((string) ($data['nama'] ?? '')),
            'no_hp'  => trim((string) ($data['no_hp'] ?? '')),
            'alamat' => $this->nullableString($data['alamat'] ?? null),
        ]);
    }

    /**
     * Hapus pelanggan.
     * Controller harus menangani PDOException jika pelanggan masih punya order.
     */
    public function hapus(int $id): bool
    {
        return $this->delete($id);
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }
}
