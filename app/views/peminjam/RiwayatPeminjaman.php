<?php
// Memanggil header layout halaman peminjam
include '../app/views/layout/Header.php';
?>

<h3>🔁 Riwayat Peminjaman Saya</h3>

<?php
// Menampilkan pesan sukses jika pengajuan pengembalian berhasil
if (isset($_GET['success'])) :
?>
    <p style="color:#16a34a; font-weight:600; margin-bottom:10px;">
        ✓ Pengembalian berhasil diajukan. Silakan tunggu konfirmasi petugas.
    </p>

<?php
// Menampilkan pesan error jika pengajuan pengembalian gagal
elseif (isset($_GET['error'])) :
?>
    <p style="color:#b91c1c; font-weight:600; margin-bottom:10px;">
        ✗ Gagal mengajukan pengembalian. Coba lagi.
    </p>
<?php endif; ?>

<!-- Tabel untuk menampilkan riwayat peminjaman -->
<table border="1" width="100%" cellpadding="8" cellspacing="0">
    <tr>
        <th>Alat</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Jumlah</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php
    // Menampilkan pesan jika tidak ada data peminjaman
    if (empty($data['pinjam'])):
    ?>
        <tr>
            <td colspan="5" style="text-align:center; color:red;">
                Tidak ada data peminjaman
            </td>
        </tr>
    <?php endif; ?>

    <?php
    // Menampilkan data riwayat peminjaman satu per satu
    foreach($data['pinjam'] as $row):
    ?>
    <tr>
        <td><?= htmlspecialchars($row['nama_alat']); ?></td>
        <td><?= $row['tanggal_pinjam']; ?></td>
        <td><?= $row['tanggal_kembali']; ?></td>
        <td><?= $row['total_item']; ?></td>

        <td>
            <?php
            // Menentukan warna status peminjaman
            $warna = $row['status'] == 'Menunggu' ? 'orange' :
                     ($row['status'] == 'Di Setujui' ? 'green' :
                     ($row['status'] == 'Di Tolak' ? 'red' : 'gray'));
            ?>
            <b style="color:<?= $warna; ?>">
                <?= strtoupper($row['status']); ?>
            </b>
        </td>

        <td>
            <?php
            // Menampilkan tombol pengajuan pengembalian jika status disetujui
            if ($row['status'] == 'Di Setujui'):
                // Cek apakah sudah mengajukan pengembalian (kondisi sudah diisi)
                if (!empty($row['kondisi'])):
            ?>
                    <span style="color: orange; font-weight: 600;">⏳ Menunggu Konfirmasi</span>
                <?php else: ?>
                    <a href="<?= BASEURL; ?>/peminjam/riwayat?ajukan=<?= $row['id_peminjaman']; ?>"
                       class="btn btn-primary"
                       onclick="return confirm('Ajukan pengembalian untuk alat ini?')">
                       ↩ Ajukan Pengembalian
                    </a>
                <?php endif; ?>
            <?php elseif ($row['status'] == 'Kembali'): ?>
                <span style="color: green; font-weight: 600;">✓ Sudah Dikembalikan</span>
            <?php elseif ($row['status'] == 'Menunggu'): ?>
                <span style="color: orange; font-weight: 600;">⏳ Menunggu Persetujuan</span>
            <?php elseif ($row['status'] == 'Di Tolak'): ?>
                <span style="color: red; font-weight: 600;">✗ Ditolak</span>
            <?php else: ?>
                <span style="color: gray;">-</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>



<?php
// Memanggil footer layout halaman
include '../app/views/layout/Footer.php';
?>
