-- ============================================================
-- DATABASE: Sistem Manajemen Kegiatan Desa
-- Tabel: kegiatan
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_kegiatan_desa`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_kegiatan_desa`;

CREATE TABLE `kegiatan` (
    `id`               INT(11)      NOT NULL AUTO_INCREMENT,
    `nama_kegiatan`    VARCHAR(255) NOT NULL,
    `deskripsi`        TEXT         NULL,
    `tanggal_kegiatan` DATE         NOT NULL,
    `lokasi`           VARCHAR(255) NOT NULL,
    `status`           ENUM('Akan Datang', 'Sedang Berjalan', 'Selesai') NOT NULL DEFAULT 'Akan Datang',
    `created_at`       DATETIME     NULL,
    `updated_at`       DATETIME     NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh (opsional)
INSERT INTO `kegiatan` (`nama_kegiatan`, `deskripsi`, `tanggal_kegiatan`, `lokasi`, `status`, `created_at`, `updated_at`) VALUES
('Gotong Royong Bersih Desa', 'Kegiatan rutin membersihkan lingkungan desa bersama warga.', '2025-07-05', 'Seluruh Wilayah Desa', 'Akan Datang', NOW(), NOW()),
('Posyandu Balita Bulan Juli', 'Pemeriksaan kesehatan rutin untuk balita dan ibu hamil.', '2025-07-10', 'Balai Posyandu RT 03', 'Akan Datang', NOW(), NOW()),
('Musyawarah Desa (Musdes)', 'Rapat besar membahas Rencana Kerja Pemerintah Desa (RKPDes) tahun 2026.', '2025-06-20', 'Balai Desa', 'Selesai', NOW(), NOW());