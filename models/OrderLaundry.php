<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class OrderLaundry extends Model
{
    protected string $table = 'order_laundry';
    protected string $primaryKey = 'id_order';

    private const STATUSES = [
        'menunggu',
        'dicuci',
        'dikeringkan',
        'disetrika',
        'selesai',
        'diambil',
    ];

    /**
     * Cari order lengkap berdasarkan nomor nota.
     *
     * @return array<string, mixed>|null
     */
    public function findByNomorNota(string $nomorNota): ?array
    {
        $sql = $this->selectDetailSql() . ' WHERE o.nomor_nota = :nomor_nota LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['nomor_nota' => trim($nomorNota)]);

        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * Detail order berdasarkan ID (join pelanggan + paket).
     *
     * @return array<string, mixed>|null
     */
    public function findDetail(int $id): ?array
    {
        $sql = $this->selectDetailSql() . ' WHERE o.id_order = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * Daftar order dengan filter status / keyword / tanggal.
     *
     * @param array{status?: string, keyword?: string, tanggal?: string} $filter
     * @return array<int, array<string, mixed>>
     */
    public function semuaDenganFilter(array $filter = []): array
    {
        $where = [];
        $params = [];

        $status = trim((string) ($filter['status'] ?? ''));
        if ($status !== '' && in_array($status, self::STATUSES, true)) {
            $where[] = 'o.status_cucian = :status';
            $params['status'] = $status;
        }

        $keyword = trim((string) ($filter['keyword'] ?? ''));
        if ($keyword !== '') {
            $where[] = '(o.nomor_nota LIKE :keyword_nota OR p.nama LIKE :keyword_nama)';
            $params['keyword_nota'] = '%' . $keyword . '%';
            $params['keyword_nama'] = '%' . $keyword . '%';
        }

        $tanggal = trim((string) ($filter['tanggal'] ?? ''));
        if ($tanggal !== '') {
            $where[] = 'DATE(o.tanggal_masuk) = :tanggal';
            $params['tanggal'] = $tanggal;
        }

        $sql = $this->selectDetailSql();

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY o.tanggal_masuk DESC, o.id_order DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Simpan order baru, kembalikan ID.
     */
    public function buat(array $data): int
    {
        $status = (string) ($data['status_cucian'] ?? 'menunggu');
        if (!in_array($status, self::STATUSES, true)) {
            $status = 'menunggu';
        }

        $sql = 'INSERT INTO order_laundry (
                    nomor_nota,
                    id_pelanggan,
                    id_paket,
                    harga_satuan,
                    berat,
                    jumlah_item,
                    total_biaya,
                    status_cucian,
                    tanggal_masuk,
                    estimasi_selesai,
                    catatan
                ) VALUES (
                    :nomor_nota,
                    :id_pelanggan,
                    :id_paket,
                    :harga_satuan,
                    :berat,
                    :jumlah_item,
                    :total_biaya,
                    :status_cucian,
                    :tanggal_masuk,
                    :estimasi_selesai,
                    :catatan
                )';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nomor_nota'       => trim((string) ($data['nomor_nota'] ?? '')),
            'id_pelanggan'     => (int) ($data['id_pelanggan'] ?? 0),
            'id_paket'         => (int) ($data['id_paket'] ?? 0),
            'harga_satuan'     => (float) ($data['harga_satuan'] ?? 0),
            'berat'            => $this->nullableFloat($data['berat'] ?? null),
            'jumlah_item'      => $this->nullableInt($data['jumlah_item'] ?? null),
            'total_biaya'      => (float) ($data['total_biaya'] ?? 0),
            'status_cucian'    => $status,
            'tanggal_masuk'    => (string) ($data['tanggal_masuk'] ?? date('Y-m-d H:i:s')),
            'estimasi_selesai' => $this->nullableString($data['estimasi_selesai'] ?? null),
            'catatan'          => $this->nullableString($data['catatan'] ?? null),
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Ubah status cucian.
     */
    public function ubahStatus(int $id, string $status, ?string $tanggalSelesai = null): bool
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Status cucian tidak valid.');
        }

        if ($status === 'diambil') {
            $tanggalSelesai = $tanggalSelesai ?: date('Y-m-d H:i:s');
        } else {
            $tanggalSelesai = null;
        }

        $sql = 'UPDATE order_laundry
                SET status_cucian = :status,
                    tanggal_selesai = :tanggal_selesai
                WHERE id_order = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id'              => $id,
            'status'          => $status,
            'tanggal_selesai' => $tanggalSelesai,
        ]);
    }

    /**
     * Data ringkasan dashboard.
     *
     * Pendapatan dihitung per tanggal agar pemilik usaha bisa memilih
     * tanggal tertentu dan melihat pemasukan hari itu.
     *
     * @param string|null $tanggal Format Y-m-d; default hari ini.
     * @return array<string, mixed>
     */
    public function ringkasanDashboard(?string $tanggal = null): array
    {
        $tanggal = $this->normalisasiTanggal($tanggal);

        $orderHariIni = (int) $this->db
            ->query('SELECT COUNT(*) FROM order_laundry WHERE DATE(tanggal_masuk) = CURDATE()')
            ->fetchColumn();

        $orderAktif = (int) $this->db
            ->query("SELECT COUNT(*) FROM order_laundry WHERE status_cucian <> 'diambil'")
            ->fetchColumn();

        $stmtTanggal = $this->db->prepare(
            'SELECT COUNT(*) AS jumlah_order, COALESCE(SUM(total_biaya), 0) AS pendapatan
             FROM order_laundry
             WHERE DATE(tanggal_masuk) = :tanggal'
        );
        $stmtTanggal->execute(['tanggal' => $tanggal]);
        $ringkasanTanggal = $stmtTanggal->fetch() ?: ['jumlah_order' => 0, 'pendapatan' => 0];

        $pendapatanBulanIni = (float) $this->db
            ->query('SELECT COALESCE(SUM(total_biaya), 0)
                     FROM order_laundry
                     WHERE YEAR(tanggal_masuk) = YEAR(CURDATE())
                       AND MONTH(tanggal_masuk) = MONTH(CURDATE())')
            ->fetchColumn();

        $sqlTerbaru = $this->selectDetailSql()
            . ' ORDER BY o.tanggal_masuk DESC, o.id_order DESC LIMIT 5';

        return [
            'order_hari_ini'       => $orderHariIni,
            'order_aktif'          => $orderAktif,
            'tanggal_pendapatan'   => $tanggal,
            'pendapatan_harian'    => (float) ($ringkasanTanggal['pendapatan'] ?? 0),
            'order_tanggal'        => (int) ($ringkasanTanggal['jumlah_order'] ?? 0),
            'pendapatan_bulan_ini' => $pendapatanBulanIni,
            'order_terbaru'        => $this->db->query($sqlTerbaru)->fetchAll(),
        ];
    }

    /**
     * Pastikan tanggal yang dipakai query valid (Y-m-d).
     */
    private function normalisasiTanggal(?string $tanggal): string
    {
        $tanggal = trim((string) $tanggal);
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);

        if ($date === false || $date->format('Y-m-d') !== $tanggal) {
            return date('Y-m-d');
        }

        return $tanggal;
    }

    private function selectDetailSql(): string
    {
        return 'SELECT o.*,
                       p.nama AS nama_pelanggan,
                       p.no_hp,
                       p.alamat,
                       pk.nama_paket,
                       pk.jenis
                FROM order_laundry o
                INNER JOIN pelanggan p ON p.id_pelanggan = o.id_pelanggan
                INNER JOIN paket_layanan pk ON pk.id_paket = o.id_paket';
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }

    private function nullableFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }
}
