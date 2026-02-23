<?php

// Model untuk mengelola seluruh data admin (pengguna, alat, kategori, peminjaman)
class AdminModel {

    // Menyimpan koneksi database
    private $db;

    // Menginisialisasi koneksi database
    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    // Mengambil semua data pengguna
    public function getAllPengguna() {
        $result = mysqli_query($this->db, "SELECT * FROM pengguna");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil satu data pengguna berdasarkan ID
    public function getPenggunaById($id) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM pengguna WHERE id_pengguna = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    // Menambahkan pengguna baru ke database
    // Cek apakah username sudah ada
    public function isUsernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $stmt = mysqli_prepare($this->db, "SELECT id_pengguna FROM pengguna WHERE username = ? AND id_pengguna != ?");
            mysqli_stmt_bind_param($stmt, "si", $username, $excludeId);
        } else {
            $stmt = mysqli_prepare($this->db, "SELECT id_pengguna FROM pengguna WHERE username = ?");
            mysqli_stmt_bind_param($stmt, "s", $username);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $exists = mysqli_num_rows($result) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    public function tambahPengguna($data) {
        // Cek username sudah ada atau belum
        if ($this->isUsernameExists($data['username'])) {
            $_SESSION['error_message'] = "Username '{$data['username']}' sudah digunakan. Pilih username lain.";
            return false;
        }

        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $this->db,
            "INSERT INTO pengguna (nama, username, password, email, role, no_handphone, alamat)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssssss",
            $data['nama'],
            $data['username'],
            $password,
            $data['email'],
            $data['role'],
            $data['hp'],
            $data['alamat']
        );

        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    }

    // Memperbarui data pengguna (dengan atau tanpa ganti password)
    public function updatePengguna($id, $data) {
        // Cek username sudah ada atau belum (kecuali username sendiri)
        if ($this->isUsernameExists($data['username'], $id)) {
            $_SESSION['error_message'] = "Username '{$data['username']}' sudah digunakan. Pilih username lain.";
            return false;
        }

        if (!empty($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = mysqli_prepare(
                $this->db,
                "UPDATE pengguna SET nama=?, username=?, password=?, email=?, role=?, no_handphone=?, alamat=? WHERE id_pengguna=?"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "sssssssi",
                $data['nama'],
                $data['username'],
                $password,
                $data['email'],
                $data['role'],
                $data['hp'],
                $data['alamat'],
                $id
            );
        } else {
            $stmt = mysqli_prepare(
                $this->db,
                "UPDATE pengguna SET nama=?, username=?, email=?, role=?, no_handphone=?, alamat=? WHERE id_pengguna=?"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $data['nama'],
                $data['username'],
                $data['email'],
                $data['role'],
                $data['hp'],
                $data['alamat'],
                $id
            );
        }

        return mysqli_stmt_execute($stmt);
    }

    // ================= ALAT =================

    // Mengambil semua alat yang belum dihapus
    public function getAllAlat() {
        $result = mysqli_query(
            $this->db,
            "SELECT a.*, k.nama_kategori FROM alat a
             LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
             WHERE a.deleted_at IS NULL
             ORDER BY a.id_alat DESC"
        );
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil alat yang berada di trash (soft delete)
    public function getTrashAlat() {
        $result = mysqli_query(
            $this->db,
            "SELECT a.*, k.nama_kategori FROM alat a
             LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
             WHERE a.deleted_at IS NOT NULL"
        );
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil data alat berdasarkan ID
    public function getAlatById($id) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM alat WHERE id_alat = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    // Menambahkan alat baru
    public function tambahAlat($data) {
        $stmt = mysqli_prepare(
            $this->db,
            "INSERT INTO alat (id_kategori, nama_alat, kondisi, stok) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "issi",
            $data['id_kategori'],
            $data['nama_alat'],
            $data['kondisi'],
            $data['stok']
        );
        return mysqli_stmt_execute($stmt);
    }

    // Memperbarui data alat
    public function updateAlat($id, $data) {
        $stmt = mysqli_prepare(
            $this->db,
            "UPDATE alat SET id_kategori=?, nama_alat=?, kondisi=?, stok=? WHERE id_alat=?"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "issii",
            $data['id_kategori'],
            $data['nama_alat'],
            $data['kondisi'],
            $data['stok'],
            $id
        );
        return mysqli_stmt_execute($stmt);
    }

    // Menandai alat sebagai terhapus (soft delete)
    public function softDeleteAlat($id) {
        $now = date('Y-m-d H:i:s');
        $stmt = mysqli_prepare($this->db, "UPDATE alat SET deleted_at=? WHERE id_alat=?");
        mysqli_stmt_bind_param($stmt, "si", $now, $id);
        return mysqli_stmt_execute($stmt);
    }

    // Mengembalikan alat dari trash
    public function restoreAlat($id) {
        $stmt = mysqli_prepare($this->db, "UPDATE alat SET deleted_at=NULL WHERE id_alat=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    // Menghapus alat secara permanen
    public function permanentDeleteAlat($id) {
        $stmt = mysqli_prepare($this->db, "DELETE FROM alat WHERE id_alat=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    // ================= KATEGORI =================

    // Mengambil semua kategori
    public function getAllKategori() {
        $result = mysqli_query($this->db, "SELECT * FROM kategori");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil kategori berdasarkan ID
    public function getKategoriById($id) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM kategori WHERE id_kategori = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    // Menambahkan kategori baru
    public function tambahKategori($nama) {
        $stmt = mysqli_prepare($this->db, "INSERT INTO kategori (nama_kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        return mysqli_stmt_execute($stmt);
    }

    // Memperbarui kategori
    public function updateKategori($id, $nama) {
        $stmt = mysqli_prepare($this->db, "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
        mysqli_stmt_bind_param($stmt, "si", $nama, $id);
        return mysqli_stmt_execute($stmt);
    }

    // ================= PEMINJAMAN =================

    // Mengambil semua peminjaman yang belum dihapus
    public function getAllPeminjaman() {
        $sql = "SELECT p.*, u.nama, a.nama_alat
                FROM peminjaman p
                LEFT JOIN pengguna u ON p.id_pengguna = u.id_pengguna
                LEFT JOIN alat a ON p.id_alat = a.id_alat
                WHERE p.deleted_at IS NULL
                ORDER BY p.id_peminjaman DESC";
        $result = mysqli_query($this->db, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil peminjaman yang berada di trash
    public function getTrashPeminjaman() {
        $sql = "SELECT p.*, u.nama, a.nama_alat
                FROM peminjaman p
                LEFT JOIN pengguna u ON p.id_pengguna = u.id_pengguna
                LEFT JOIN alat a ON p.id_alat = a.id_alat
                WHERE p.deleted_at IS NOT NULL
                ORDER BY p.deleted_at DESC";
        $result = mysqli_query($this->db, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil peminjaman berdasarkan ID
    public function getPeminjamanById($id) {
        $stmt = mysqli_prepare($this->db, "SELECT * FROM peminjaman WHERE id_peminjaman = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    // Memperbarui data peminjaman
    public function updatePeminjaman($id, $data) {
        $stmt = mysqli_prepare(
            $this->db,
            "UPDATE peminjaman SET status = ?, tanggal_kembali = ?, total_item = ? WHERE id_peminjaman = ?"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "ssii",
            $data['status'],
            $data['tanggal_kembali'],
            $data['total_item'],
            $id
        );
        return mysqli_stmt_execute($stmt);
    }

    // Menandai peminjaman sebagai terhapus (soft delete)
    public function softDeletePeminjaman($id) {
        $now = date('Y-m-d H:i:s');
        $stmt = mysqli_prepare($this->db, "UPDATE peminjaman SET deleted_at = ? WHERE id_peminjaman = ?");
        mysqli_stmt_bind_param($stmt, "si", $now, $id);
        return mysqli_stmt_execute($stmt);
    }

    // Mengembalikan peminjaman dari trash
    public function restorePeminjaman($id) {
        $stmt = mysqli_prepare($this->db, "UPDATE peminjaman SET deleted_at = NULL WHERE id_peminjaman = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    // Menghapus peminjaman secara permanen
    public function permanentDeletePeminjaman($id) {
        $stmt = mysqli_prepare($this->db, "DELETE FROM peminjaman WHERE id_peminjaman = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    // ================= GLOBAL =================

    // Menghapus data berdasarkan tabel dengan aturan khusus
    public function hapusData($tabel, $primaryKey, $id) {
        if ($tabel === 'pengguna') return $this->hapusPengguna($id);
        if ($tabel === 'alat') return $this->softDeleteAlat($id);
        if ($tabel === 'peminjaman') return $this->softDeletePeminjaman($id);

        $stmt = mysqli_prepare($this->db, "DELETE FROM $tabel WHERE $primaryKey=?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    // Menghapus pengguna beserta data peminjamannya menggunakan transaksi
    private function hapusPengguna($id) {
        mysqli_begin_transaction($this->db);
        try {
            mysqli_query($this->db, "DELETE FROM peminjaman WHERE id_pengguna = $id");
            mysqli_query($this->db, "DELETE FROM pengguna WHERE id_pengguna = $id");
            mysqli_commit($this->db);
            return true;
        } catch (Exception $e) {
            mysqli_rollback($this->db);
            return false;
        }
    }

    // Mengambil statistik untuk dashboard admin
    public function getStats() {
        return [
            'total_alat' => mysqli_num_rows(mysqli_query($this->db, "SELECT id_alat FROM alat WHERE deleted_at IS NULL")),
            'total_pengguna' => mysqli_num_rows(mysqli_query($this->db, "SELECT id_pengguna FROM pengguna")),
            'total_kategori' => mysqli_num_rows(mysqli_query($this->db, "SELECT id_kategori FROM kategori")),
            'pending' => mysqli_num_rows(mysqli_query($this->db, "SELECT id_peminjaman FROM peminjaman WHERE status='Menunggu'")),
            'disetujui' => mysqli_num_rows(mysqli_query($this->db, "SELECT id_peminjaman FROM peminjaman WHERE status='Di Setujui'")),
            'ditolak' => mysqli_num_rows(mysqli_query($this->db, "SELECT id_peminjaman FROM peminjaman WHERE status='Di Tolak'")),
            'dikembalikan' => mysqli_num_rows(mysqli_query($this->db, "SELECT id_peminjaman FROM peminjaman WHERE status='Kembali' AND deleted_at IS NULL")),
        ];
    }
}
