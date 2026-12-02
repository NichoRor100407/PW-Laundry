<?php
/**
 * PelangganController
 *
 * Pemilik: Anggota 1 (modul master data).
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/Pelanggan.php';
require_once __DIR__ . '/../helpers/functions.php';

class PelangganController
{
    private const ERROR_KEY = 'pelanggan_errors';

    public function __construct(private Pelanggan $pelanggan)
    {
    }

    /**
     * Data untuk halaman daftar pelanggan.
     *
     * @return array{pelangganList: array<int, array<string, mixed>>, keyword: string}
     */
    public function index(): array
    {
        clear_old();

        $keyword = trim((string) ($_GET['keyword'] ?? ''));

        return [
            'pelangganList' => $this->pelanggan->cari($keyword),
            'keyword'       => $keyword,
        ];
    }

    /**
     * Data untuk form tambah/ubah pelanggan.
     *
     * @return array{pelanggan: array<string, mixed>|null, errors: array<string, string>, old: array<string, mixed>}
     */
    public function form(): array
    {
        $aksi = (string) ($_GET['aksi'] ?? '');
        $id = $aksi === 'ubah' ? $this->idFromQuery() : null;
        $pelanggan = null;

        if ($aksi === 'ubah' && $id === null) {
            flash('error', 'Data pelanggan tidak valid.');
            redirect('pelanggan.php');
        }

        if ($id !== null) {
            $pelanggan = $this->pelanggan->find($id);

            if ($pelanggan === null) {
                flash('error', 'Pelanggan tidak ditemukan.');
                redirect('pelanggan.php');
            }
        }

        return [
            'pelanggan' => $pelanggan,
            'errors'    => $this->takeErrors(),
            'old'       => $this->takeOld(),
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
            redirect('pelanggan.php?aksi=tambah');
        }

        try {
            $this->pelanggan->simpan($data);
        } catch (PDOException $exception) {
            error_log('Gagal menyimpan pelanggan: ' . $exception->getMessage());
            flash('error', 'Pelanggan gagal disimpan. Silakan coba lagi.');
            set_old($data);
            redirect('pelanggan.php?aksi=tambah');
        }

        $this->clearErrors();
        clear_old();
        flash('success', 'Pelanggan berhasil ditambahkan.');
        redirect('pelanggan.php');
    }

    public function ubah(): never
    {
        verify_csrf();

        $id = $this->idFromPost();

        if ($id === null) {
            flash('error', 'Data pelanggan tidak valid.');
            redirect('pelanggan.php');
        }

        if ($this->pelanggan->find($id) === null) {
            flash('error', 'Pelanggan tidak ditemukan.');
            redirect('pelanggan.php');
        }

        $data = $this->input();
        $errors = $this->validate($data);

        if ($errors !== []) {
            $this->setErrors($errors);
            set_old($data);
            redirect('pelanggan.php?aksi=ubah&id=' . $id);
        }

        try {
            $this->pelanggan->ubah($id, $data);
        } catch (PDOException $exception) {
            error_log('Gagal mengubah pelanggan: ' . $exception->getMessage());
            flash('error', 'Pelanggan gagal diubah. Silakan coba lagi.');
            set_old($data);
            redirect('pelanggan.php?aksi=ubah&id=' . $id);
        }

        $this->clearErrors();
        clear_old();
        flash('success', 'Pelanggan berhasil diubah.');
        redirect('pelanggan.php');
    }

    public function hapus(): never
    {
        verify_csrf();

        $id = $this->idFromPost();

        if ($id === null) {
            flash('error', 'Data pelanggan tidak valid.');
            redirect('pelanggan.php');
        }

        try {
            $this->pelanggan->hapus($id);
        } catch (PDOException $exception) {
            error_log('Gagal menghapus pelanggan: ' . $exception->getMessage());

            if ((string) $exception->getCode() === '23000') {
                flash('error', 'Pelanggan masih memiliki order dan tidak bisa dihapus.');
            } else {
                flash('error', 'Pelanggan gagal dihapus. Silakan coba lagi.');
            }

            redirect('pelanggan.php');
        }

        $this->clearErrors();
        clear_old();
        flash('success', 'Pelanggan berhasil dihapus.');
        redirect('pelanggan.php');
    }

    /**
     * @return array{nama: string, no_hp: string, alamat: string}
     */
    private function input(): array
    {
        return [
            'nama'   => trim((string) ($_POST['nama'] ?? '')),
            'no_hp'  => trim((string) ($_POST['no_hp'] ?? '')),
            'alamat' => trim((string) ($_POST['alamat'] ?? '')),
        ];
    }

    /**
     * @param array{nama: string, no_hp: string, alamat: string} $data
     * @return array<string, string>
     */
    private function validate(array $data): array
    {
        $errors = [];

        $nama = $data['nama'];
        if ($nama === '') {
            $errors['nama'] = 'Nama wajib diisi.';
        } elseif (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) {
            $errors['nama'] = 'Nama harus 3-100 karakter.';
        }

        $noHp = $data['no_hp'];
        if ($noHp === '') {
            $errors['no_hp'] = 'Nomor HP wajib diisi.';
        } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $noHp)) {
            $errors['no_hp'] = 'Nomor HP harus 8-20 karakter dan hanya berisi angka, +, -, atau spasi.';
        }

        if (mb_strlen($data['alamat']) > 1000) {
            $errors['alamat'] = 'Alamat maksimal 1000 karakter.';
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
