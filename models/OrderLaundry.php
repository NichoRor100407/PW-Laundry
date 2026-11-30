<?php
/**
 * Model order laundry.
 *
 * Pemilik: Anggota 1.
 * Query harus mengembalikan data join pelanggan + paket agar view
 * tidak perlu query sendiri.
 */

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class OrderLaundry extends Model
{
    protected string $table = 'order_laundry';
    protected string $primaryKey = 'id_order';

    /**
     * Cari order lengkap berdasarkan nomor nota.
     *
     * @return array<string, mixed>|null
     */
    public function findByNomorNota(string $nomorNota): ?array
    {
        // TODO Anggota 1: JOIN pelanggan + paket_layanan WHERE nomor_nota = :nomor.
        throw new LogicException('TODO Anggota 1: OrderLaundry::findByNomorNota()');
    }

    /**
     * Detail order berdasarkan ID (join pelanggan + paket).
     *
     * @return array<string, mixed>|null
     */
    public function findDetail(int $id): ?array
    {
        // TODO Anggota 1: JOIN pelanggan + paket_layanan WHERE id_order = :id.
        throw new LogicException('TODO Anggota 1: OrderLaundry::findDetail()');
    }

    /**
     * Daftar order dengan filter status / keyword / tanggal.
     *
     * @param array{status?: string, keyword?: string, tanggal?: string} $filter
     * @return array<int, array<string, mixed>>
     */
    public function semuaDenganFilter(array $filter = []): array
    {
        // TODO Anggota 1: JOIN + WHERE dinamis memakai prepared statement.
        throw new LogicException('TODO Anggota 1: OrderLaundry::semuaDenganFilter()');
    }

    /**
     * Simpan order baru, kembalikan ID.
     */
    public function buat(array $data): int
    {
        // TODO Anggota 1: INSERT order_laundry.
        throw new LogicException('TODO Anggota 1: OrderLaundry::buat()');
    }

    /**
     * Ubah status cucian.
     */
    public function ubahStatus(int $id, string $status, ?string $tanggalSelesai = null): bool
    {
        // TODO Anggota 1: UPDATE status_cucian, tanggal_selesai.
        throw new LogicException('TODO Anggota 1: OrderLaundry::ubahStatus()');
    }

    /**
     * Data ringkasan dashboard.
     *
     * @return array<string, mixed>
     */
    public function ringkasanDashboard(): array
    {
        // TODO Anggota 1: count order hari ini, order aktif, pendapatan bulan ini.
        throw new LogicException('TODO Anggota 1: OrderLaundry::ringkasanDashboard()');
    }
}
