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
        return $this->all('jenis ASC, nama_paket ASC');
    }

    /**
     * Paket yang aktif untuk form order.
     *
     * @return array<int, array<string, mixed>>
     */
    public function aktif(): array
    {
        $sql = 'SELECT * FROM paket_layanan
                WHERE aktif = 1
                ORDER BY jenis ASC, nama_paket ASC';

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Simpan paket baru, kembalikan ID.
     */
    public function simpan(array $data): int
    {
        $sql = 'INSERT INTO paket_layanan
                    (nama_paket, jenis, harga, estimasi_hari, aktif)
                VALUES
                    (:nama_paket, :jenis, :harga, :estimasi_hari, :aktif)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nama_paket'    => trim((string) ($data['nama_paket'] ?? '')),
            'jenis'         => (string) ($data['jenis'] ?? 'kiloan'),
            'harga'         => (float) ($data['harga'] ?? 0),
            'estimasi_hari' => (int) ($data['estimasi_hari'] ?? 3),
            'aktif'         => (int) ($data['aktif'] ?? 1) === 1 ? 1 : 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Ubah paket.
     */
    public function ubah(int $id, array $data): bool
    {
        $sql = 'UPDATE paket_layanan
                SET nama_paket = :nama_paket,
                    jenis = :jenis,
                    harga = :harga,
                    estimasi_hari = :estimasi_hari
                WHERE id_paket = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id'            => $id,
            'nama_paket'    => trim((string) ($data['nama_paket'] ?? '')),
            'jenis'         => (string) ($data['jenis'] ?? 'kiloan'),
            'harga'         => (float) ($data['harga'] ?? 0),
            'estimasi_hari' => (int) ($data['estimasi_hari'] ?? 3),
        ]);
    }

    /**
     * Aktifkan / nonaktifkan paket.
     */
    public function setAktif(int $id, bool $aktif): bool
    {
        $sql = 'UPDATE paket_layanan SET aktif = :aktif WHERE id_paket = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id'    => $id,
            'aktif' => $aktif ? 1 : 0,
        ]);
    }
}
