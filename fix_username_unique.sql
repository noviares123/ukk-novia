-- Script untuk membuat username UNIQUE
-- Jalankan di phpMyAdmin

-- 1. Cek apakah ada username yang dobel
SELECT username, COUNT(*) as jumlah 
FROM pengguna 
GROUP BY username 
HAVING COUNT(*) > 1;

-- 2. Kalau ada yang dobel, hapus atau ubah dulu username yang dobel
-- Contoh: UPDATE pengguna SET username = 'username_baru' WHERE id_pengguna = X;

-- 3. Tambah UNIQUE constraint di kolom username
ALTER TABLE `pengguna` 
ADD UNIQUE KEY `unique_username` (`username`);

-- 4. Verifikasi
SHOW INDEX FROM pengguna;

-- Selesai! Sekarang username tidak bisa dobel
