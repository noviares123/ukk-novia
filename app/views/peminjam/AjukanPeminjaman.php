<?php include '../app/views/layout/Header.php'; ?>

<!-- Judul halaman form pengajuan -->
<h3>➕ Form Pengajuan Peminjaman</h3>

<?php
// Menampilkan pesan error
if (isset($_GET['error'])) : 
    if ($_GET['error'] === 'stok') : ?>
        <p style="color:#b91c1c; font-weight:600; margin-bottom:10px;">
            ❌ Stok tidak mencukupi. Pilih jumlah lain.
        </p>
    <?php else : ?>
        <div style="background:#fee2e2; border-left:4px solid #dc2626; padding:15px; border-radius:8px; margin-bottom:20px;">
            <p style="color:#b91c1c; font-weight:600; margin:0;">
                ❌ <?= htmlspecialchars(urldecode($_GET['error'])); ?>
            </p>
        </div>
    <?php endif;
endif; ?>

<!-- Form pengajuan peminjaman -->
<form action="<?= BASEURL; ?>/peminjam/ajukan" method="POST">

    <!-- Pilih alat yang akan dipinjam -->
    <label>Alat</label><br>
    <select name="id_alat" required>
        <option value="">-- Pilih Alat --</option>

        <!-- Loop data alat dari controller -->
        <?php foreach($data['alat'] as $alat): ?>
            <option value="<?= $alat['id_alat']; ?>">
                <?= $alat['nama_alat']; ?> (Stok: <?= $alat['stok']; ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <!-- Tanggal mulai peminjaman -->
    <label>Tanggal Pinjam</label><br>
    <input type="date" name="tanggal_pinjam"
           value="<?= date('Y-m-d'); ?>" required>
    <br><br>

    <!-- Tanggal pengembalian (estimasi, default +7 hari) -->
    <label>Tanggal Kembali (Estimasi)</label><br>
    <input type="date" name="tanggal_kembali"
           value="<?= date('Y-m-d', strtotime('+7 days')); ?>" required>
    <br><br>

    <!-- Jumlah alat yang dipinjam -->
    <label>Jumlah</label><br>
    <input type="number" name="total_item" min="1" value="1" required>
    <br><br>

    <!-- Tombol submit dan batal -->
    <button type="submit">Kirim Pengajuan</button>
    <a class="btn-modal" href="<?= BASEURL; ?>/peminjam/daftar">Batal</a>
</form>

<?php include '../app/views/layout/Footer.php'; ?>
