<?php

// ============================================================
// FILE: app/Config/Routes.php
// Tambahkan baris-baris berikut ke dalam file Routes.php
// yang sudah ada di CI4 Anda (di dalam blok $routes->...)
// ============================================================

// ... (konfigurasi routes CI4 bawaan di atas)

/*
 | ---------------------------------------------------------------
 |  ROUTES MODUL KEGIATAN DESA
 | ---------------------------------------------------------------
 | Prefix 'kegiatan' digunakan agar URL tetap bersih dan terstruktur.
 | Contoh URL yang dihasilkan:
 |   GET  /kegiatan          -> index()  (Daftar semua kegiatan)
 |   GET  /kegiatan/create   -> create() (Tampilkan form tambah)
 |   POST /kegiatan/store    -> store()  (Proses simpan data baru)
 |   GET  /kegiatan/edit/1   -> edit()   (Tampilkan form edit)
 |   POST /kegiatan/update/1 -> update() (Proses update data)
 |   GET  /kegiatan/delete/1 -> delete() (Proses hapus data)
 */

$routes->get('kegiatan',                'Kegiatan::index');
$routes->get('kegiatan/create',         'Kegiatan::create');
$routes->post('kegiatan/store',         'Kegiatan::store');
$routes->get('kegiatan/edit/(:num)',    'Kegiatan::edit/$1');
$routes->post('kegiatan/update/(:num)', 'Kegiatan::update/$1');
$routes->get('kegiatan/delete/(:num)', 'Kegiatan::delete/$1');

// (:num) memastikan parameter ID hanya menerima angka,
// ini adalah lapisan keamanan pertama dari serangan URL manipulation.