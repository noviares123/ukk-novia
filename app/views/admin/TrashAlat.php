<?php include '../app/views/layout/Header.php'; ?>
<!-- Memanggil header layout -->

<div class="box">
    <!-- Container halaman trash alat -->

    <h3>🗑️ Trash Alat</h3>
    <!-- Judul halaman trash -->

    <p>Data alat yang dihapus. Anda bisa restore atau hapus permanent.</p>
    <!-- Deskripsi halaman -->

    <a href="<?= BASEURL; ?>/admin/alat" class="btn-modal" style="margin-bottom:15px;">← Kembali ke Alat</a>
    <!-- Tombol kembali ke halaman alat -->

    <table>
        <thead>
            <tr>
                <!-- Header tabel data alat -->
                <th>No</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Stok</th>
                <th>Dihapus Pada</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data['alat'])): ?>
                <!-- Kondisi jika data trash kosong -->
                <tr>
                    <td colspan="7" style="text-align:center;">Trash kosong</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($data['alat'] as $alat): ?>
                <!-- Loop data alat yang ada di trash -->
                <tr>
                    <td><?= $no++; ?></td>
                    <!-- Nomor urut -->

                    <td><?= htmlspecialchars($alat['nama_alat']); ?></td>
                    <!-- Nama alat -->

                    <td><?= htmlspecialchars($alat['nama_kategori'] ?? '-'); ?></td>
                    <!-- Kategori alat -->

                    <td><?= htmlspecialchars($alat['kondisi']); ?></td>
                    <!-- Kondisi alat -->

                    <td><?= htmlspecialchars($alat['stok']); ?></td>
                    <!-- Jumlah stok -->

                    <td><?= date('d/m/Y H:i', strtotime($alat['deleted_at'])); ?></td>
                    <!-- Waktu alat dihapus -->

                    <td>
                        <!-- Aksi restore atau hapus permanent -->
                        <a href="<?= BASEURL; ?>/admin/restoreAlat?id=<?= $alat['id_alat']; ?>" 
                           onclick="return confirm('Restore alat ini?')" 
                           class="btn-modal">
                            ↩️ Restore
                        </a>
                        <a href="<?= BASEURL; ?>/admin/permanentDeleteAlat?id=<?= $alat['id_alat']; ?>" 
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
