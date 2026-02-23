-- Script untuk mengecek dan memperbaiki struktur database
-- Jalankan query ini satu per satu untuk debugging

-- 1. Cek struktur tabel peminjaman
DESCRIBE peminjaman;

-- 2. Cek data peminjaman yang statusnya 'Di Setujui' dan kondisi sudah diisi
SELECT id_peminjaman, id_pengguna, id_alat, status, kondisi, tanggal_pinjam, tanggal_kembali, total_item
FROM peminjaman
WHERE status = 'Di Setujui' AND kondisi IS NOT NULL AND kondisi != '';

-- 3. Cek semua data peminjaman
SELECT id_peminjaman, id_pengguna, id_alat, status, kondisi, tanggal_pinjam, tanggal_kembali, total_item
FROM peminjaman
ORDER BY id_peminjaman DESC;

-- 4. Jika kolom kondisi tidak ada, tambahkan dengan query ini:
-- ALTER TABLE peminjaman ADD COLUMN kondisi VARCHAR(50) NULL AFTER total_item;

-- 5. Jika kolom deleted_at tidak ada, tambahkan dengan query ini:
-- ALTER TABLE peminjaman ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL AFTER kondisi;
