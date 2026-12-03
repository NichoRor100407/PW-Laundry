<?php
/**
 * StatusController
 *
 * Pemilik: Anggota 2.
 * Pencarian status publik dan pembaruan tahapan cucian.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/OrderLaundry.php';
require_once __DIR__ . '/../helpers/functions.php';

class StatusController
{
    public function __construct(private OrderLaundry $order)
    {
    }

    /**
     * Form publik + hasil pencarian nomor nota.
     *
     * @return array{order: array<string, mixed>|null, errors: array<string, string>, old: array{nomor_nota: string}}
     */
    public function cek(): array
    {
        $nomor = mb_strtoupper(trim((string) ($_GET['nomor_nota'] ?? '')));
        $errors = [];
        $order = null;

        // Kunjungan pertama tanpa parameter: tampilkan form kosong tanpa error.
        // Validasi tetap berjalan saat form disubmit (termasuk nilai kosong).
        if (!array_key_exists('nomor_nota', $_GET)) {
            return [
                'order'  => null,
                'errors' => [],
                'old'    => ['nomor_nota' => ''],
            ];
        }

        if ($nomor === '') {
            $errors['nomor_nota'] = 'Nomor nota wajib diisi.';
        } elseif (preg_match('/^LDR-\d{8}-\d{4,}$/', $nomor) !== 1) {
            $errors['nomor_nota'] = 'Format nomor nota tidak valid. Contoh: LDR-20261130-0001.';
        } else {
            $order = $this->order->findByNomorNota($nomor);

            if ($order === null) {
                $errors['nomor_nota'] = 'Nomor nota tidak ditemukan. Periksa kembali nomor nota Anda.';
            }
        }

        return [
            'order'  => $order,
            'errors' => $errors,
            'old'    => ['nomor_nota' => $nomor],
        ];
    }

    /**
     * Perbarui status cucian (POST).
     */
    public function perbarui(): never
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('order.php');
        }

        verify_csrf();

        $id = filter_input(INPUT_POST, 'id_order', FILTER_VALIDATE_INT);

        if (!is_int($id) || $id < 1) {
            flash('error', 'Data order tidak valid.');
            redirect('order.php');
        }

        $status = trim((string) ($_POST['status_cucian'] ?? ''));

        if (!array_key_exists($status, status_flow())) {
            flash('error', 'Status cucian tidak valid.');
            redirect('order-detail.php?id=' . $id);
        }

        $order = $this->order->findDetail($id);

        if ($order === null) {
            flash('error', 'Order tidak ditemukan.');
            redirect('order.php');
        }

        try {
            $this->order->ubahStatus(
                $id,
                $status,
                $status === 'diambil' ? date('Y-m-d H:i:s') : null
            );
        } catch (Throwable $exception) {
            error_log('Gagal memperbarui status order: ' . $exception->getMessage());
            flash('error', 'Status cucian gagal diperbarui. Silakan coba lagi.');
            redirect('order-detail.php?id=' . $id);
        }

        flash('success', 'Status cucian diperbarui menjadi ' . status_label($status) . '.');
        redirect('order-detail.php?id=' . $id);
    }
}
