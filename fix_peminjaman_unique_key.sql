-- Script untuk memperbaiki masalah UNIQUE KEY di tabel peminjaman
-- Masalah: id_pengguna tidak boleh UNIQUE karena satu user bisa pinjam berkali-kali

-- 1. Cek struktur tabel peminjaman dan index yang ada
SHOW CREATE TABLE peminjaman;
SHOW INDEX FROM peminjaman;

-- 2. Hapus UNIQUE constraint dari id_pengguna (jika ada)
-- Ganti 'id_pengguna' dengan nama index yang sebenarnya jika berbeda
ALTER TABLE `peminjaman` DROP INDEX `id_pengguna`;

-- 3. Verifikasi struktur tabel sudah benar
DESCRIBE peminjaman;
SHOW INDEX FROM peminjaman;

-- Catatan: 
-- - PRIMARY KEY tetap di id_peminjaman (AUTO_INCREMENT)
-- - id_pengguna dan id_alat hanya INDEX biasa, bukan UNIQUE
-- - Satu user boleh pinjam berkali-kali
