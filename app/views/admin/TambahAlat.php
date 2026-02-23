<?php include '../app/views/layout/Header.php'; ?>
<!-- Memanggil header layout -->

<div class="box">
    <!-- Container form tambah alat -->

    <h3>Tambah Alat</h3>
    <!-- Judul halaman -->

    <form method="POST">
        <!-- Form untuk menambahkan data alat -->

        <input name="nama_alat" placeholder="Nama Alat" required>
        <!-- Input nama alat -->

        <select name="id_kategori" required>
            <!-- Dropdown pilihan kategori alat -->
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($data['kategori'] as $k) : ?>
                <option value="<?= $k['id_kategori']; ?>">
                    <?= htmlspecialchars($k['nama_kategori']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="kondisi" required>
            <!-- Dropdown kondisi ketersediaan alat -->
            <option value="Tersedia">Tersedia</option>
            <option value="Tidak Tersedia">Tidak Tersedia</option>
        </select>

        <input name="stok" type="number" placeholder="Stok" required>
        <!-- Input jumlah stok alat -->

        <br><br>

        <button name="simpan" class="button">Tambah Alat</button>
        <!-- Tombol simpan data alat -->

        <a class="btn-modal" href="<?= BASEURL; ?>/admin/alat">Batal</a>
        <!-- Tombol kembali ke halaman alat -->
    </form>
</div>

<?php include '../app/views/layout/Footer.php'; ?>
<!-- Memanggil footer layout -->
