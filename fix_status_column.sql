-- Script untuk memperbaiki kolom status di tabel peminjaman
-- Masalah: Kolom status terlalu kecil untuk menampung "Dikembalikan"

-- Cek struktur kolom status saat ini
DESCRIBE peminjaman;

-- Opsi 1: Jika menggunakan VARCHAR, perbesar ukurannya
ALTER TABLE `peminjaman` 
MODIFY COLUMN `status` VARCHAR(20) NOT NULL DEFAULT 'Menunggu';

-- Opsi 2: Jika menggunakan ENUM, tambahkan nilai "Dikembalikan"
-- ALTER TABLE `peminjaman` 
-- MODIFY COLUMN `status` ENUM('Menunggu', 'Di Setujui', 'Di Tolak', 'Dikembalikan') NOT NULL DEFAULT 'Menunggu';

-- Setelah menjalankan salah satu query di atas, coba lagi proses pengembalian!
