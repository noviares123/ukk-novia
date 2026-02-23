<?php include '../app/views/layout/Header.php'; ?>
<!-- Memanggil file Header (navbar, head HTML, dll) -->

<div class="box">
    <!-- Container utama halaman -->

    <h3>📂 Kategori Alat</h3>
    <!-- Judul halaman -->

    <br><br>

    <!-- Tombol untuk menuju halaman tambah kategori -->
    <a class="btn-modal" href="<?= BASEURL; ?>/admin/tambahKategori">
        + Tambah Kategori
    </a>

    <br><br>
    <hr>

    <!-- Tabel data kategori -->
    <table>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>

        <!-- Looping data kategori dari controller -->
        <?php $no = 1; ?>
        <?php foreach ($data['kategori'] as $k) : ?>
        <tr>
            <!-- Menampilkan nomor urut -->
            <td><?= $no++; ?></td>

            <!-- Menampilkan nama kategori (diamankan dari XSS) -->
            <td><?= htmlspecialchars($k['nama_kategori']); ?></td>

            <!-- Tombol aksi Edit dan Hapus -->
            <td>
                <!-- Link edit kategori berdasarkan ID -->
                <a class="btn-modal"
                   href="<?= BASEURL ?>/admin/editKategori?id=<?= $k['id_kategori']; ?>">
                   Edit
                </a>

                <!-- Link hapus kategori dengan konfirmasi -->
                <a class="btn-modal"
                   href="<?= BASEURL ?>/admin/kategori?hapus=<?= $k['id_kategori']; ?>"
                   onclick="return confirm('Hapus kategori ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        <!-- Akhir looping kategori -->
    </table>

</div>

<?php include '../app/views/layout/Footer.php'; ?>
<!-- Memanggil file Footer -->
