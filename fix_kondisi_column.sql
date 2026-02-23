-- Script untuk memperbaiki kolom kondisi di tabel peminjaman
-- Masalah: Kolom kondisi seharusnya NULL saat peminjaman baru dibuat

-- 1. Cek struktur kolom kondisi
DESCRIBE peminjaman;

-- 2. Ubah kolom kondisi agar bisa NULL (PENTING!)
ALTER TABLE `peminjaman` 
MODIFY COLUMN `kondisi` VARCHAR(50) NULL DEFAULT NULL;

-- 3. JANGAN jalankan UPDATE ini dulu, nanti setelah struktur berubah
-- UPDATE `peminjaman` 
-- SET `kondisi` = NULL 
-- WHERE `status` = 'Di Setujui' AND `kondisi` = '';

-- 4. Verifikasi - cek data peminjaman
SELECT id_peminjaman, id_pengguna, status, kondisi 
FROM peminjaman 
WHERE status = 'Di Setujui';

-- Catatan:
-- - Kondisi hanya diisi saat peminjam klik "Ajukan Pengembalian"
-- - Kondisi NULL atau kosong = belum ajukan pengembalian
-- - Kondisi terisi (Baik/Rusak) = sudah ajukan pengembalian, menunggu konfirmasi petugas
