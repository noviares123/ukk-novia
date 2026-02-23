<?php include '../app/views/layout/Header.php'; ?>
<!-- Memanggil header layout -->

<div class="box">
    <!-- Container halaman trash peminjaman -->

    <h3>🗑️ Trash Peminjaman</h3>
    <!-- Judul halaman -->

    <p>Data peminjaman yang dihapus. Anda bisa restore atau hapus permanent.</p>
    <!-- Deskripsi halaman -->

    <a href="<?= BASEURL; ?>/admin/peminjaman" class="btn-modal" style="margin-bottom:15px;">
        ← Kembali ke Peminjaman
    </a>
    <!-- Tombol kembali ke halaman peminjaman -->

    <table>
        <thead>
            <tr>
                <!-- Header tabel -->
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Dihapus Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['peminjaman'])): ?>
                <!-- Kondisi jika trash peminjaman kosong -->
                <tr>
                    <td colspan="9" style="text-align:center;">Trash kosong</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($data['peminjaman'] as $p): ?>
                <!-- Loop data peminjaman di trash -->
                <tr>
                    <td><?= $no++; ?></td>
                    <!-- Nomor urut -->

                    <td><?= htmlspecialchars($p['nama']); ?></td>
                    <!-- Nama peminjam -->

                    <td><?= htmlspecialchars($p['nama_alat']); ?></td>
                    <!-- Nama alat -->

                    <td><?= date('d/m/Y', strtotime($p['tanggal_pinjam'])); ?></td>
                    <!-- Tanggal pinjam -->

                    <td><?= date('d/m/Y', strtotime($p['tanggal_kembali'])); ?></td>
                    <!-- Tanggal kembali -->

                    <td><?= htmlspecialchars($p['total_item']); ?></td>
                    <!-- Jumlah alat dipinjam -->

                    <td><?= htmlspecialchars($p['status']); ?></td>
                    <!-- Status peminjaman -->

                    <td><?= date('d/m/Y H:i', strtotime($p['deleted_at'])); ?></td>
                    <!-- Waktu data dihapus -->

                    <td>
                        <!-- Aksi restore dan hapus permanent -->
                        <a href="<?= BASEURL; ?>/admin/restorePeminjaman?id=<?= $p['id_peminjaman']; ?>" 
                           onclick="return confirm('Restore peminjaman ini?')" 
                           class="btn-modal">
                            ↩️ Restore
                        </a>
                        <a href="<?= BASEURL; ?>/admin/permanentDeletePeminjaman?id=<?= $p['id_peminjaman']; ?>" 
                           onclick="return confirm('Hapus PERMANENT? Data tidak bisa dikembalikan!')" 
                           class="btn-modal">
                            🗑️ Hapus Permanent
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../app/views/layout/Footer.php'; ?>
<!-- Memanggil footer layout -->
