<?php
/**
 * PaketController
 *
 * Pemilik: Anggota 1 (modul master data).
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/PaketLayanan.php';
require_once __DIR__ . '/../helpers/functions.php';

class PaketController
{
    private const ERROR_KEY = 'paket_errors';

    public function __construct(private PaketLayanan $paket)
    {
    }

    /**
     * @return array{paketList: array<int, array<string, mixed>>}
     */
    public function index(): array
    {
        clear_old();

        return [
            'paketList' => $this->paket->semua(),
        ];
    }

    /**
     * @return array{paket: array<string, mixed>|null, errors: array<string, string>, old: array<string, mixed>}
     */
    public function form(): array
    {
        $aksi = (string) ($_GET['aksi'] ?? '');
        $id = $aksi === 'ubah' ? $this->idFromQuery() : null;
        $paket = null;

        if ($aksi === 'ubah' && $id === null) {
            flash('error', 'Data paket layanan tidak valid.');
            redirect('paket.php');
        }

        if ($id !== null) {
            $paket = $this->paket->find($id);

            if ($paket === null) {
                flash('error', 'Paket layanan tidak ditemukan.');
                redirect('paket.php');
            }
        }

        return [
            'paket'  => $paket,
            'errors' => $this->takeErrors(),
            'old'    => $this->takeOld(),
        ];
    }

    public function simpan(): never
    {
        verify_csrf();

        $data = $this->input();
        $errors = $this->validate($data);

        if ($errors !== []) {
            $this->setErrors($errors);
            set_old($data);
            redirect('paket.php?aksi=tambah');
        }

        try {
            $this->paket->simpan($data);
        } catch (PDOException $exception) {
            error_log('Gagal menyimpan paket: ' . $exception->getMessage());
            flash('error', 'Paket layanan gagal disimpan. Silakan coba lagi.');
            set_old($data);
            redirect('paket.php?aksi=tambah');
        }

        $this->clearErrors();
        clear_old();
        flash('success', 'Paket layanan berhasil ditambahkan.');
        redirect('paket.php');
    }

    public function ubah(): never
    {
        verify_csrf();

        $id = $this->idFromPost();

        if ($id === null) {
            flash('error', 'Data paket layanan tidak valid.');
            redirect('paket.php');
        }

        if ($this->paket->find($id) === null) {
            flash('error', 'Paket layanan tidak ditemukan.');
            redirect('paket.php');
        }

        $data = $this->input();
        $errors = $this->validate($data);

        if ($errors !== []) {
            $this->setErrors($errors);
            set_old($data);
            redirect('paket.php?aksi=ubah&id=' . $id);
        }

        try {
            $this->paket->ubah($id, $data);
        } catch (PDOException $exception) {
            error_log('Gagal mengubah paket: ' . $exception->getMessage());
            flash('error', 'Paket layanan gagal diubah. Silakan coba lagi.');
            set_old($data);
            redirect('paket.php?aksi=ubah&id=' . $id);
        }

        $this->clearErrors();
        clear_old();
        flash('success', 'Paket layanan berhasil diubah.');
        redirect('paket.php');
    }

    public function setAktif(): never
    {
        verify_csrf();

        $id = $this->idFromPost();

        if ($id === null) {
            flash('error', 'Data paket layanan tidak valid.');
            redirect('paket.php');
        }

        if ($this->paket->find($id) === null) {
            flash('error', 'Paket layanan tidak ditemukan.');
            redirect('paket.php');
        }

        $aktif = (string) ($_POST['aktif'] ?? '') === '1';

        try {
            $this->paket->setAktif($id, $aktif);
        } catch (PDOException $exception) {
            error_log('Gagal mengubah status paket: ' . $exception->getMessage());
            flash('error', 'Status paket layanan gagal diubah. Silakan coba lagi.');
            redirect('paket.php');
        }

        $this->clearErrors();
        clear_old();
        flash('success', $aktif ? 'Paket layanan diaktifkan.' : 'Paket layanan dinonaktifkan.');
        redirect('paket.php');
    }

    /**
     * @return array{nama_paket: string, jenis: string, harga: string, estimasi_hari: string}
     */
    private function input(): array
    {
        return [
            'nama_paket'    => trim((string) ($_POST['nama_paket'] ?? '')),
            'jenis'         => trim((string) ($_POST['jenis'] ?? '')),
            'harga'         => str_replace(',', '.', trim((string) ($_POST['harga'] ?? ''))),
            'estimasi_hari' => trim((string) ($_POST['estimasi_hari'] ?? '')),
        ];
    }

    /**
     * @param array{nama_paket: string, jenis: string, harga: string, estimasi_hari: string} $data
     * @return array<string, string>
     */
    private function validate(array $data): array
    {
        $errors = [];

        $nama = $data['nama_paket'];
        if ($nama === '') {
            $errors['nama_paket'] = 'Nama paket wajib diisi.';
        } elseif (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
            $errors['nama_paket'] = 'Nama paket harus 3-100 karakter.';
        }

        if (!in_array($data['jenis'], ['kiloan', 'satuan'], true)) {
            $errors['jenis'] = 'Jenis paket harus kiloan atau satuan.';
        }

        if ($data['harga'] === '' || !is_numeric($data['harga']) || (float) $data['harga'] <= 0) {
            $errors['harga'] = 'Harga wajib diisi dan harus lebih dari 0.';
        }

        $estimasi = filter_var(
            $data['estimasi_hari'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 30]]
        );

        if ($estimasi === false) {
            $errors['estimasi_hari'] = 'Estimasi selesai harus 1-30 hari.';
        }

        return $errors;
    }

    private function idFromQuery(): ?int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        return is_int($id) && $id > 0 ? $id : null;
    }

    private function idFromPost(): ?int
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        return is_int($id) && $id > 0 ? $id : null;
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
