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
require_once __DIR__ . '/../helpers/functions.php';

class OrderController
{
    private const ERROR_KEY = 'order_errors';
    private const MAX_NOMOR_ATTEMPTS = 5;
    private const MAX_TOTAL = 9999999999.99;
    private const MAX_BERAT = 9999.99;

    public function __construct(
        private OrderLaundry $order,
        private Pelanggan $pelanggan,
        private PaketLayanan $paket
    ) {
    }

    /**
     * Data halaman daftar order.
     *
     * @return array{orderList: array<int, array<string, mixed>>, filter: array<string, string>, keyword: string}
     */
    public function index(): array
    {
        $status = trim((string) ($_GET['status'] ?? ''));
        $keyword = trim((string) ($_GET['keyword'] ?? ''));

        if ($status !== '' && !array_key_exists($status, status_flow())) {
            $status = '';
        }

        $filter = [
            'status'  => $status,
            'keyword' => $keyword,
        ];

        return [
            'orderList' => $this->order->semuaDenganFilter($filter),
            'filter'    => $filter,
            'keyword'   => $keyword,
        ];
    }

    /**
     * Data halaman form order baru.
     *
     * @return array{pelangganList: array<int, array<string, mixed>>, paketList: array<int, array<string, mixed>>, errors: array<string, string>, old: array<string, mixed>}
     */
    public function create(): array
    {
        return [
            'pelangganList' => $this->pelanggan->cari(''),
            'paketList'     => $this->paket->aktif(),
            'errors'        => $this->takeErrors(),
            'old'           => $this->takeOld(),
        ];
    }

    /**
     * Simpan order baru (POST).
     *
     * Alur: CSRF -> validasi -> hitung total di server -> nomor nota dalam
     * transaksi (retry bila benturan) -> redirect ke nota (PRG).
     */
    public function store(): never
    {
        verify_csrf();

        $input = $this->input();
        [$errors, $payload] = $this->prepareOrder($input);

        if ($errors !== []) {
            $this->setErrors($errors);
            set_old($input);
            redirect('order-baru.php');
        }

        $db = db();
        $nomorNota = '';

        try {
            $db->beginTransaction();

            for ($attempt = 1; $attempt <= self::MAX_NOMOR_ATTEMPTS; $attempt++) {
                $nomorNota = $this->buatNomorNota();
                $payload['nomor_nota'] = $nomorNota;

                try {
                    $this->order->buat($payload);
                    break;
                } catch (PDOException $exception) {
                    if ($attempt >= self::MAX_NOMOR_ATTEMPTS || !$this->isDuplicateNomorNota($exception)) {
                        throw $exception;
                    }
                }
            }

            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Gagal membuat order: ' . $exception->getMessage());
            flash('error', 'Order gagal disimpan. Silakan coba lagi.');
            set_old($input);
            redirect('order-baru.php');
        }

        $this->clearErrors();
        clear_old();
        flash('success', 'Order berhasil dibuat.');
        redirect('nota.php?nomor=' . rawurlencode($nomorNota));
    }

    /**
     * Data halaman detail order.
     *
     * @return array{order: array<string, mixed>, statusFlow: array<string, string>, errors: array<string, string>}
     */
    public function detail(): array
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!is_int($id) || $id < 1) {
            flash('error', 'Data order tidak valid.');
            redirect('order.php');
        }

        $order = $this->order->findDetail($id);

        if ($order === null) {
            flash('error', 'Order tidak ditemukan.');
            redirect('order.php');
        }

        return [
            'order'      => $order,
            'statusFlow' => status_flow(),
            'errors'     => [],
        ];
    }

    /**
     * Data nota siap cetak berdasarkan nomor nota.
     *
     * @return array{order: array<string, mixed>}
     */
    public function nota(): array
    {
        $nomor = trim((string) ($_GET['nomor'] ?? $_GET['nomor_nota'] ?? ''));
        $nomor = mb_strtoupper($nomor);

        $order = $nomor === '' ? null : $this->order->findByNomorNota($nomor);

        if ($order === null) {
            flash('error', 'Nota tidak ditemukan. Periksa kembali nomor nota.');
            redirect('order.php');
        }

        return [
            'order' => $order,
        ];
    }

    /**
     * Format nomor nota: LDR-YYYYMMDD-XXXX.
     *
     * Wajib dipanggil di dalam transaksi agar sequence harian konsisten.
     */
    private function buatNomorNota(): string
    {
        $prefix = 'LDR-' . date('Ymd') . '-';

        $sql = 'SELECT nomor_nota
                FROM order_laundry
                WHERE nomor_nota LIKE :prefix
                ORDER BY CAST(SUBSTRING_INDEX(nomor_nota, \'-\', -1) AS UNSIGNED) DESC
                LIMIT 1
                FOR UPDATE';

        $stmt = db()->prepare($sql);
        $stmt->execute(['prefix' => $prefix . '%']);

        $last = $stmt->fetchColumn();
        $urut = 1;

        if (is_string($last) && preg_match('/-(\d+)$/', $last, $matches) === 1) {
            $urut = (int) $matches[1] + 1;
        }

        return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    private function isDuplicateNomorNota(PDOException $exception): bool
    {
        return (string) $exception->getCode() === '23000'
            && stripos($exception->getMessage(), 'nomor_nota') !== false;
    }

    /**
     * @return array{id_pelanggan: string, id_paket: string, berat: string, jumlah_item: string, catatan: string}
     */
    private function input(): array
    {
        return [
            'id_pelanggan' => trim((string) ($_POST['id_pelanggan'] ?? '')),
            'id_paket'     => trim((string) ($_POST['id_paket'] ?? '')),
            'berat'        => str_replace(',', '.', trim((string) ($_POST['berat'] ?? ''))),
            'jumlah_item'  => trim((string) ($_POST['jumlah_item'] ?? '')),
            'catatan'      => trim((string) ($_POST['catatan'] ?? '')),
        ];
    }

    /**
     * Validasi input lalu susun payload order. Total selalu dihitung di
     * server dari harga paket yang tersimpan, bukan dari input browser.
     *
     * @param array{id_pelanggan: string, id_paket: string, berat: string, jumlah_item: string, catatan: string} $input
     * @return array{0: array<string, string>, 1: array<string, mixed>}
     */
    private function prepareOrder(array $input): array
    {
        $errors = [];

        $idPelanggan = filter_var($input['id_pelanggan'], FILTER_VALIDATE_INT);
        $pelanggan = null;

        if ($idPelanggan === false || $idPelanggan < 1) {
            $errors['id_pelanggan'] = 'Pelanggan wajib dipilih.';
        } else {
            $pelanggan = $this->pelanggan->find((int) $idPelanggan);

            if ($pelanggan === null) {
                $errors['id_pelanggan'] = 'Pelanggan tidak ditemukan.';
            }
        }

        $idPaket = filter_var($input['id_paket'], FILTER_VALIDATE_INT);
        $paket = null;

        if ($idPaket === false || $idPaket < 1) {
            $errors['id_paket'] = 'Paket layanan wajib dipilih.';
        } else {
            $paket = $this->paket->find((int) $idPaket);

            if ($paket === null) {
                $errors['id_paket'] = 'Paket layanan tidak ditemukan.';
            } elseif ((int) $paket['aktif'] !== 1) {
                $errors['id_paket'] = 'Paket layanan sudah tidak aktif. Pilih paket lain.';
            }
        }

        if (mb_strlen($input['catatan']) > 500) {
            $errors['catatan'] = 'Catatan maksimal 500 karakter.';
        }

        $berat = null;
        $jumlahItem = null;

        if ($paket !== null && !isset($errors['id_paket'])) {
            if ($paket['jenis'] === 'kiloan') {
                if ($input['berat'] === '') {
                    $errors['berat'] = 'Berat wajib diisi untuk paket kiloan.';
                } elseif (!is_numeric($input['berat'])) {
                    $errors['berat'] = 'Berat harus berupa angka.';
                } else {
                    $berat = round((float) $input['berat'], 2);

                    if ($berat <= 0) {
                        $errors['berat'] = 'Berat harus lebih dari 0.';
                    } elseif ($berat > self::MAX_BERAT) {
                        $errors['berat'] = 'Berat melebihi batas yang didukung.';
                    }
                }
            } else {
                if ($input['jumlah_item'] === '') {
                    $errors['jumlah_item'] = 'Jumlah item wajib diisi untuk paket satuan.';
                } else {
                    $jumlah = filter_var(
                        $input['jumlah_item'],
                        FILTER_VALIDATE_INT,
                        ['options' => ['min_range' => 1, 'max_range' => 65535]]
                    );

                    if ($jumlah === false) {
                        $errors['jumlah_item'] = 'Jumlah item harus bilangan bulat minimal 1.';
                    } else {
                        $jumlahItem = (int) $jumlah;
                    }
                }
            }
        }

        if ($errors !== [] || $pelanggan === null || $paket === null) {
            return [$errors, []];
        }

        $hargaSatuan = (float) $paket['harga'];
        $kuantitas = $paket['jenis'] === 'kiloan' ? (float) $berat : (int) $jumlahItem;
        $totalBiaya = round($hargaSatuan * $kuantitas, 2);

        if ($totalBiaya > self::MAX_TOTAL) {
            $errors['total_biaya'] = 'Total biaya melebihi batas yang didukung.';

            return [$errors, []];
        }

        $estimasiHari = max(1, (int) $paket['estimasi_hari']);

        $payload = [
            'id_pelanggan'     => (int) $pelanggan['id_pelanggan'],
            'id_paket'         => (int) $paket['id_paket'],
            'harga_satuan'     => $hargaSatuan,
            'berat'            => $paket['jenis'] === 'kiloan' ? $berat : null,
            'jumlah_item'      => $paket['jenis'] === 'satuan' ? $jumlahItem : null,
            'total_biaya'      => $totalBiaya,
            'status_cucian'    => 'menunggu',
            'tanggal_masuk'    => date('Y-m-d H:i:s'),
            'estimasi_selesai' => date('Y-m-d', strtotime('+' . $estimasiHari . ' days')),
            'catatan'          => $input['catatan'] === '' ? null : $input['catatan'],
        ];

        return [[], $payload];
    }

    /**
     * @param array<string, string> $errors
     */
    private function setErrors(array $errors): void
    {
        session_start_once();
        $_SESSION[self::ERROR_KEY] = $errors;
    }

    /**
     * @return array<string, string>
     */
    private function takeErrors(): array
    {
        session_start_once();

        $errors = $_SESSION[self::ERROR_KEY] ?? [];
        unset($_SESSION[self::ERROR_KEY]);

        return is_array($errors) ? $errors : [];
    }

    private function clearErrors(): void
    {
        session_start_once();
        unset($_SESSION[self::ERROR_KEY]);
    }

    /**
     * @return array<string, mixed>
     */
    private function takeOld(): array
    {
        session_start_once();

        $old = $_SESSION['_old'] ?? [];
        unset($_SESSION['_old']);

        return is_array($old) ? $old : [];
    }
}
