<?php include '../app/views/layout/Header.php'; // Memanggil header layout ?>

<div class="box"> <!-- Container utama halaman -->
    <h3>✅ Setujui / Tolak Peminjaman</h3> <!-- Judul halaman -->

    <table> <!-- Tabel data peminjaman -->
        <tr>
            <th>Nama Peminjam</th>
            <th>Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($data['pinjam'] as $p) : // Loop data peminjaman ?>
        <tr>
            <td><?= htmlspecialchars($p['nama']); ?></td> <!-- Nama peminjam -->
            <td><?= htmlspecialchars($p['nama_alat']); ?></td> <!-- Nama alat -->
            <td><?= $p['tanggal_pinjam']; ?></td> <!-- Tanggal pinjam -->
            <td><?= $p['tanggal_kembali']; ?></td> <!-- Tanggal kembali -->
            <td><span class="badge petugas"><?= $p['status']; ?></span></td> <!-- Status peminjaman -->
            <td>
                <!-- Aksi menyetujui peminjaman -->
                <a href="<?= BASEURL ?>/petugas/setujui?aksi=setuju&id=<?= $p['id_peminjaman']; ?>"
                   onclick="return confirm('Setujui peminjaman ini?')"
                   class="btn btn-success">✔ Setujui</a>
                <!-- Aksi menolak peminjaman -->
                <a href="<?= BASEURL ?>/petugas/setujui?aksi=tolak&id=<?= $p['id_peminjaman']; ?>"
                   onclick="return confirm('Tolak peminjaman ini?')"
                   class="btn btn-danger">✖ Tolak</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include '../app/views/layout/Footer.php'; // Memanggil footer layout ?>
