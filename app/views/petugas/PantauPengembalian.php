<?php include '../app/views/layout/Header.php'; ?>
<!-- Memanggil header layout -->

<h3>👁 Pantau Pengembalian Alat</h3>
<!-- Judul halaman pantau pengembalian alat -->

<?php if (isset($_SESSION['debug_info'])) : ?>
<!-- Menampilkan informasi debug jika tersedia -->
    <div style="background:#dbeafe; border-left:4px solid #3b82f6; padding:15px; border-radius:8px; margin-bottom:20px;">
        <p style="color:#1e40af; font-weight:600; margin:0;">
            ℹ️ Debug Info: <?= htmlspecialchars($_SESSION['debug_info']); ?>
            <!-- Isi pesan debug -->
        </p>
    </div>
    <?php unset($_SESSION['debug_info']); ?>
<?php endif; ?>

<?php if (isset($_GET['success'])) : ?>
<!-- Menampilkan notifikasi jika proses pengembalian berhasil -->
    <p style="color:#16a34a; font-weight:600; margin-bottom:10px;">
        <?php if ($_GET['success'] == 1) : ?>
            ✓ Pengembalian berhasil disetujui. Stok telah dikembalikan.
            <!-- Pesan saat pengembalian disetujui -->
        <?php else : ?>
            ✓ Pengembalian berhasil ditolak.
            <!-- Pesan saat pengembalian ditolak -->
        <?php endif; ?>
    </p>
<?php elseif (isset($_GET['error'])) : ?>
<!-- Menampilkan notifikasi jika proses pengembalian gagal -->
    <div style="background:#fee2e2; border-left:4px solid #dc2626; padding:15px; border-radius:8px; margin-bottom:20px;">
        <p style="color:#b91c1c; font-weight:600; margin:0 0 10px 0;">
            ✗ Gagal memproses pengembalian.
            <!-- Pesan gagal -->
        </p>

        <?php if (isset($_SESSION['debug_error'])) : ?>
        <!-- Menampilkan detail error (debug) -->
            <p style="color:#991b1b; font-size:13px; margin:0; background:#fef2f2; padding:10px; border-radius:5px;">
                <strong>Detail Error:</strong> <?= htmlspecialchars($_SESSION['debug_error']); ?>
            </p>
            <?php unset($_SESSION['debug_error']); ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (empty($data['kembali'])): ?>
<!-- Kondisi jika tidak ada pengajuan pengembalian alat -->
    <div style="background:#fff3cd; border-left:4px solid #ffc107; padding:15px; border-radius:8px; margin-bottom:20px;">
        <p style="margin:0; color:#856404;">
            ℹ️ Tidak ada pengajuan pengembalian yang menunggu konfirmasi.
            <!-- Pesan data kosong -->
        </p>

        <?php if (isset($data['debug_count'])) : ?>
        <!-- Menampilkan jumlah data hasil query (debug) -->
            <p style="margin:5px 0 0 0; color:#856404; font-size:12px;">
                Debug: Query mengembalikan <?= $data['debug_count']; ?> data
            </p>
        <?php endif; ?>

        <p style="margin:10px 0 0 0;">
            <!-- Tombol untuk masuk ke mode debug -->
            <a href="<?= BASEURL; ?>/petugas/pantau?debug=1" class="btn btn-secondary" style="font-size:12px; padding:6px 12px;">
                🔍 Lihat Semua Data (Debug Mode)
            </a>
        </p>
    </div>

<?php else: ?>
<!-- Tabel data pengajuan pengembalian alat -->

    <table>
        <tr>
            <th>Nama Peminjam</th>
            <th>Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data['kembali'] as $k) : ?>
        <!-- Menampilkan data pengembalian per peminjaman -->
        <tr>
            <td><?= htmlspecialchars($k['nama']); ?></td>
            <!-- Nama peminjam -->

            <td><?= htmlspecialchars($k['nama_alat']); ?></td>
            <!-- Nama alat -->

            <td><?= $k['tanggal_pinjam']; ?></td>
            <!-- Tanggal pinjam -->

            <td><?= $k['tanggal_kembali']; ?></td>
            <!-- Tanggal kembali -->

            <td><?= $k['total_item']; ?></td>
            <!-- Jumlah alat -->

            <td>
                <!-- Menampilkan kondisi alat dengan warna -->
                <span style="color:<?= $k['kondisi'] == 'Baik' ? 'green' : ($k['kondisi'] == 'Rusak' ? 'red' : 'orange'); ?>; font-weight:600;">
                    <?= htmlspecialchars($k['kondisi'] ?? '-'); ?>
                </span>
            </td>

            <td>
                <!-- Status menunggu konfirmasi -->
                <span class="badge" style="background:#ffc107; color:#000;">
                    ⏳ Menunggu
                </span>
            </td>

            <td>
                <!-- Tombol aksi setujui atau tolak pengembalian -->
                <a href="<?= BASEURL ?>/petugas/pantau?kembali=<?= $k['id_peminjaman']; ?>"
                   class="btn btn-success"
                   onclick="return confirm('Setujui pengembalian ini?')">✔ Setujui</a>

                <a href="<?= BASEURL ?>/petugas/pantau?tolak=<?= $k['id_peminjaman']; ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Tolak pengembalian ini?')">✖ Tolak</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php if (isset($data['debug_mode']) && $data['debug_mode']): ?>
<!-- Mode debug untuk menampilkan seluruh data peminjaman -->
    <div style="background:#f3f4f6; border:2px solid #9ca3af; padding:20px; border-radius:8px; margin-top:30px;">
        <h4>🔍 DEBUG MODE - Semua Data Peminjaman</h4>
        <!-- Judul mode debug -->
    </div>
<?php endif; ?>

<?php include '../app/views/layout/Footer.php'; ?>
<!-- Memanggil footer layout -->