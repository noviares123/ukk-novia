<?php
class PeminjamanModel {
    private $db;

    // Inisialisasi koneksi database
    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    // Membuat pengajuan peminjaman dan mengurangi stok alat
    public function buatPengajuan($id_user, $data) {
        try {
            // Ambil stok alat
            $stmt = $this->db->prepare("SELECT stok FROM alat WHERE id_alat = ?");
            $stmt->bind_param("i", $data['id_alat']);
            $stmt->execute();
            $result = $stmt->get_result();
            $alat = $result->fetch_assoc();
            $stmt->close();

            if (!$alat) {
                $_SESSION['error_message'] = "Alat tidak ditemukan";
                return false;
            }

            $stok = (int)$alat['stok'];
            $jumlah = (int)$data['total_item'];

            // Cek stok mencukupi
            if ($stok < $jumlah) {
                $_SESSION['error_message'] = "Stok tidak mencukupi. Tersedia: $stok, Diminta: $jumlah";
                return false;
            }

            // Kurangi stok alat
            $stmt = $this->db->prepare("UPDATE alat SET stok = stok - ? WHERE id_alat = ?");
            $stmt->bind_param("ii", $jumlah, $data['id_alat']);
            $stmt->execute();
            $stmt->close();

            // Simpan data peminjaman
            $stmt = $this->db->prepare("
                INSERT INTO peminjaman (id_pengguna, id_alat, tanggal_pinjam, tanggal_kembali, total_item, status)
                VALUES (?, ?, ?, ?, ?, 'Menunggu')
            ");
            $stmt->bind_param("iissi", $id_user, $data['id_alat'], $data['tanggal_pinjam'], $data['tanggal_kembali'], $jumlah);
            $result = $stmt->execute();
            
            if (!$result) {
                $_SESSION['error_message'] = "Gagal menyimpan peminjaman: " . $this->db->error;
                // Kembalikan stok yang sudah dikurangi
                $stmt2 = $this->db->prepare("UPDATE alat SET stok = stok + ? WHERE id_alat = ?");
                $stmt2->bind_param("ii", $jumlah, $data['id_alat']);
                $stmt2->execute();
                $stmt2->close();
            }
            
            $stmt->close();
            return $result;
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Error: " . $e->getMessage();
            return false;
        }
    }

    // Mengubah status peminjaman oleh admin atau petugas
    public function updateStatus($id_pinjam, $status) {
        $stmt = $this->db->prepare("UPDATE peminjaman SET status = ? WHERE id_peminjaman = ?");
        $stmt->bind_param("si", $status, $id_pinjam);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Mengambil riwayat peminjaman berdasarkan user
    public function getRiwayatByUser($id_user) {
        $stmt = $this->db->prepare("
            SELECT p.*, a.nama_alat
            FROM peminjaman p
            JOIN alat a ON p.id_alat = a.id_alat
            WHERE p.id_pengguna = ?
            ORDER BY p.id_peminjaman DESC
        ");
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }

    // Mengambil peminjaman yang disetujui dan belum dikembalikan
    public function getDisetujuiByUser($id_user) {
        $stmt = $this->db->prepare("
            SELECT p.*, a.nama_alat
            FROM peminjaman p
            JOIN alat a ON p.id_alat = a.id_alat
            WHERE p.id_pengguna = ? 
              AND p.status = 'Di Setujui'
              AND (p.kondisi IS NULL OR p.kondisi = '')
              AND p.status != 'Kembali'
            ORDER BY p.id_peminjaman DESC
        ");
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }

    // Mengajukan pengembalian alat oleh user
    public function requestPengembalian($id_user, $id_peminjaman, $tanggal_kembali, $kondisi) {
        $stmt = $this->db->prepare("
            UPDATE peminjaman
            SET tanggal_kembali = ?, kondisi = ?
            WHERE id_peminjaman = ? AND id_pengguna = ? AND status = 'Di Setujui'
        ");
        $stmt->bind_param("ssii", $tanggal_kembali, $kondisi, $id_peminjaman, $id_user);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
