<?php

// ============================================================
// FILE: app/Controllers/Kegiatan.php
// ============================================================

namespace App\Controllers;

use App\Models\KegiatanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kegiatan extends BaseController
{
    /** @var KegiatanModel Instance model yang digunakan di semua method */
    protected KegiatanModel $kegiatanModel;

    /**
     * Constructor: Inisialisasi model satu kali untuk dipakai
     * di seluruh method controller ini.
     */
    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
    }

    // =========================================================
    // READ - Menampilkan Daftar Semua Kegiatan
    // URL: GET /kegiatan
    // =========================================================
    public function index(): string
    {
        $data = [
            'title'     => 'Daftar Kegiatan Desa',
            // findAll() menggunakan Query Builder CI4 yang aman dari SQL Injection
            'kegiatan'  => $this->kegiatanModel->orderBy('tanggal_kegiatan', 'DESC')->findAll(),
        ];

        return view('kegiatan/index', $data);
    }

    // =========================================================
    // CREATE (GET) - Menampilkan Form Tambah Kegiatan
    // URL: GET /kegiatan/create
    // =========================================================
    public function create(): string
    {
        $data = [
            'title'      => 'Tambah Kegiatan Baru',
            'validation' => \Config\Services::validation(),
        ];

        return view('kegiatan/create', $data);
    }

    // =========================================================
    // CREATE (POST) - Memproses & Menyimpan Data Kegiatan Baru
    // URL: POST /kegiatan/store
    // =========================================================
    public function store()
    {
        // Ambil data dari form dan validasi menggunakan aturan di Model
        $postData = [
            'nama_kegiatan'    => $this->request->getPost('nama_kegiatan'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'tanggal_kegiatan' => $this->request->getPost('tanggal_kegiatan'),
            'lokasi'           => $this->request->getPost('lokasi'),
            'status'           => $this->request->getPost('status'),
        ];

        // Model CI4 menjalankan validasi secara otomatis saat insert().
        // Jika gagal, kita redirect kembali ke form dengan membawa error.
        if (! $this->kegiatanModel->insert($postData)) {
            // Kirim error validasi kembali ke view
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->kegiatanModel->errors());
        }

        // Jika berhasil, kirim flashdata sukses lalu redirect ke daftar
        return redirect()->to('/kegiatan')
                         ->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    // =========================================================
    // UPDATE (GET) - Menampilkan Form Edit Kegiatan
    // URL: GET /kegiatan/edit/{id}
    // =========================================================
    public function edit(int $id): string
    {
        // Cari data berdasarkan ID. find() aman dari SQL Injection.
        $kegiatan = $this->kegiatanModel->find($id);

        // Jika data tidak ditemukan, tampilkan halaman 404
        if (! $kegiatan) {
            throw new PageNotFoundException("Kegiatan dengan ID {$id} tidak ditemukan.");
        }

        $data = [
            'title'      => 'Edit Kegiatan',
            'kegiatan'   => $kegiatan,
            'validation' => \Config\Services::validation(),
        ];

        return view('kegiatan/edit', $data);
    }

    // =========================================================
    // UPDATE (POST) - Memproses Perubahan Data Kegiatan
    // URL: POST /kegiatan/update/{id}
    // =========================================================
    public function update(int $id)
    {
        // Pastikan data yang akan diupdate ada di database
        $kegiatan = $this->kegiatanModel->find($id);

        if (! $kegiatan) {
            throw new PageNotFoundException("Kegiatan dengan ID {$id} tidak ditemukan.");
        }

        $postData = [
            'nama_kegiatan'    => $this->request->getPost('nama_kegiatan'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'tanggal_kegiatan' => $this->request->getPost('tanggal_kegiatan'),
            'lokasi'           => $this->request->getPost('lokasi'),
            'status'           => $this->request->getPost('status'),
        ];

        // update() juga menjalankan validasi model secara otomatis
        if (! $this->kegiatanModel->update($id, $postData)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->kegiatanModel->errors());
        }

        return redirect()->to('/kegiatan')
                         ->with('success', 'Kegiatan berhasil diperbarui!');
    }

    // =========================================================
    // DELETE - Menghapus Data Kegiatan
    // URL: GET /kegiatan/delete/{id}
    // =========================================================
    public function delete(int $id)
    {
        // Pastikan data yang akan dihapus memang ada
        $kegiatan = $this->kegiatanModel->find($id);

        if (! $kegiatan) {
            throw new PageNotFoundException("Kegiatan dengan ID {$id} tidak ditemukan.");
        }

        // delete() menggunakan Query Builder CI4, aman dari SQL Injection
        $this->kegiatanModel->delete($id);

        return redirect()->to('/kegiatan')
                         ->with('success', 'Kegiatan berhasil dihapus.');
    }
}