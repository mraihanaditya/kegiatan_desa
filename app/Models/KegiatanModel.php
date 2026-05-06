<?php

// ============================================================
// FILE: app/Models/KegiatanModel.php
// ============================================================

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    // ---------------------------------------------------------
    // Properti Dasar Model
    // CI4 menggunakan properti ini untuk Query Builder otomatis
    // ---------------------------------------------------------

    /** @var string Nama tabel di database */
    protected $table = 'kegiatan';

    /** @var string Primary key tabel */
    protected $primaryKey = 'id';

    /** @var string Tipe return data: 'array' atau 'object' */
    protected $returnType = 'object';

    /** @var bool Aktifkan soft delete (hapus logis, bukan fisik) */
    protected $useSoftDeletes = false;

    // ---------------------------------------------------------
    // Field yang Boleh Diisi (Mass Assignment Protection)
    // Hanya field yang ada di sini yang bisa di-insert/update.
    // Ini mencegah serangan Mass Assignment.
    // ---------------------------------------------------------
    protected $allowedFields = [
        'nama_kegiatan',
        'deskripsi',
        'tanggal_kegiatan',
        'lokasi',
        'status',
    ];

    // ---------------------------------------------------------
    // Timestamps Otomatis
    // CI4 akan mengisi kolom created_at & updated_at secara
    // otomatis saat insert dan update.
    // ---------------------------------------------------------
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ---------------------------------------------------------
    // Validasi Data (Server-Side Validation)
    // Validasi ini berjalan di dalam model sebelum data disimpan,
    // memberikan lapisan keamanan tambahan di luar Controller.
    // ---------------------------------------------------------
    protected $validationRules = [
        'nama_kegiatan'    => 'required|min_length[3]|max_length[255]',
        'tanggal_kegiatan' => 'required|valid_date[Y-m-d]',
        'lokasi'           => 'required|max_length[255]',
        'status'           => 'required|in_list[Akan Datang,Sedang Berjalan,Selesai]',
    ];

    protected $validationMessages = [
        'nama_kegiatan' => [
            'required'   => 'Nama kegiatan wajib diisi.',
            'min_length' => 'Nama kegiatan minimal 3 karakter.',
        ],
        'tanggal_kegiatan' => [
            'required'   => 'Tanggal kegiatan wajib diisi.',
            'valid_date' => 'Format tanggal tidak valid.',
        ],
        'lokasi' => [
            'required' => 'Lokasi kegiatan wajib diisi.',
        ],
        'status' => [
            'required' => 'Status kegiatan wajib dipilih.',
            'in_list'  => 'Status tidak valid.',
        ],
    ];

    /** @var bool Hentikan proses jika validasi gagal */
    protected $skipValidation = false;
}