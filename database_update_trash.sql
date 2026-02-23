-- SQL Script untuk menambahkan fitur Trash (Soft Delete)
-- Jalankan script ini di database kamu

-- Tambah kolom deleted_at di tabel alat
ALTER TABLE `alat` 
ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL AFTER `stok`;

-- Tambah kolom deleted_at di tabel peminjaman
ALTER TABLE `peminjaman` 
ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL AFTER `kondisi`;

-- Selesai! Fitur trash sudah siap digunakan
