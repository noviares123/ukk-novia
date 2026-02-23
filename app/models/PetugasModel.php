<?php

class PetugasModel {

    private $db;

    // Inisialisasi koneksi database
    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    // Mengambil semua peminjaman dengan status menunggu persetujuan
    public function getPending() {
        $sql = "
            SELECT p.*, u.nama, a.nama_alat
            FROM peminjaman p
            JOIN pengguna u ON p.id_pengguna = u.id_pengguna
            JOIN alat a ON p.id_alat = a.id_alat
            WHERE p.status = 'Menunggu'
            ORDER BY p.id_peminjaman DESC
        ";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menyetujui pengajuan peminjaman
    public function setujuiPeminjaman($id) {
        $stmt = $this->db->prepare(
            "UPDATE peminjaman SET status = 'Di Setujui' WHERE id_peminjaman = ?"
        );
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Menolak peminjaman dan mengembalikan stok alat
    public function tolakPeminjaman($id) {
        $this->db->begin_transaction();

        try {
            // Mengambil data peminjaman yang akan ditolak
            $stmt = $this->db->prepare(
                "SELECT id_alat, total_item FROM peminjaman WHERE id_peminjaman = ?"
            );
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$row) {
                $this->db->rollback();
                return false;
            }

            // Mengembalikan stok alat
            $stmt = $this->db->prepare(
                "UPDATE alat SET stok = stok + ? WHERE id_alat = ?"
            );
            $stmt->bind_param("ii", $row['total_item'], $row['id_alat']);
            $stmt->execute();
            $stmt->close();

            // Mengubah status peminjaman menjadi ditolak
            $stmt = $this->db->prepare(
                "UPDATE peminjaman SET status = 'Di Tolak' WHERE id_peminjaman = ?"
            );
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    // Mengambil peminjaman yang sedang diproses pengembalian
    public function getSedangDipinjam() {
        $sql = "
            SELECT p.*, u.nama, a.nama_alat
            FROM peminjaman p
            JOIN pengguna u ON p.id_pengguna = u.id_pengguna
            JOIN alat a ON p.id_alat = a.id_alat
            WHERE p.status = 'Di Setujui'
              AND p.kondisi IS NOT NULL
              AND p.kondisi != ''
            ORDER BY p.id_peminjaman DESC
        ";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengonfirmasi pengembalian dan menambah stok alat
    public function konfirmasiKembali($id) {
        try {
            // Cek apakah begin_transaction tersedia
            if (!method_exists($this->db, 'begin_transaction')) {
                mysqli_begin_transaction($this->db);
            } else {
                $this->db->begin_transaction();
            }

            // Mengambil data peminjaman
            $stmt = $this->db->prepare(
                "SELECT id_alat, total_item FROM peminjaman WHERE id_peminjaman = ?"
            );
            
            if (!$stmt) {
                if (method_exists($this->db, 'rollback')) {
                    $this->db->rollback();
                } else {
                    mysqli_rollback($this->db);
                }
                $_SESSION['debug_error'] = "Prepare statement gagal: " . $this->db->error;
                return false;
            }

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$row) {
                if (method_exists($this->db, 'rollback')) {
                    $this->db->rollback();
                } else {
                    mysqli_rollback($this->db);
                }
                $_SESSION['debug_error'] = "Data peminjaman ID $id tidak ditemukan";
                return false;
            }

            // Menambahkan kembali stok alat
            $stmt = $this->db->prepare(
                "UPDATE alat SET stok = stok + ? WHERE id_alat = ?"
            );
            
            if (!$stmt) {
                if (method_exists($this->db, 'rollback')) {
                    $this->db->rollback();
                } else {
                    mysqli_rollback($this->db);
                }
                $_SESSION['debug_error'] = "Prepare update stok gagal: " . $this->db->error;
                return false;
            }

            $stmt->bind_param("ii", $row['total_item'], $row['id_alat']);
            $updateStok = $stmt->execute();
            
            if (!$updateStok) {
                $stmt->close();
                if (method_exists($this->db, 'rollback')) {
                    $this->db->rollback();
                } else {
                    mysqli_rollback($this->db);
                }
                $_SESSION['debug_error'] = "Gagal update stok alat ID " . $row['id_alat'] . ": " . $this->db->error;
                return false;
            }
            $stmt->close();

            // Mengubah status peminjaman menjadi dikembalikan
            $stmt = $this->db->prepare(
                "UPDATE peminjaman SET status = 'Kembali' WHERE id_peminjaman = ?"
            );
            
            if (!$stmt) {
                if (method_exists($this->db, 'rollback')) {
                    $this->db->rollback();
                } else {
                    mysqli_rollback($this->db);
                }
                $_SESSION['debug_error'] = "Prepare update status gagal: " . $this->db->error;
                return false;
            }

            $stmt->bind_param("i", $id);
            $updateStatus = $stmt->execute();
            
            if (!$updateStatus) {
                $stmt->close();
                if (method_exists($this->db, 'rollback')) {
                    $this->db->rollback();
                } else {
                    mysqli_rollback($this->db);
                }
                $_SESSION['debug_error'] = "Gagal update status peminjaman ID $id: " . $this->db->error;
                return false;
            }
            $stmt->close();

            if (method_exists($this->db, 'commit')) {
                $this->db->commit();
            } else {
                mysqli_commit($this->db);
            }
            return true;
        } catch (Exception $e) {
            if (method_exists($this->db, 'rollback')) {
                $this->db->rollback();
            } else {
                mysqli_rollback($this->db);
            }
            $_SESSION['debug_error'] = "Exception: " . $e->getMessage();
            return false;
        }
    }

    // Menolak pengajuan pengembalian dan mengosongkan kondisi
    public function tolakPengembalian($id) {
        $stmt = $this->db->prepare("
            UPDATE peminjaman 
            SET kondisi = NULL
            WHERE id_peminjaman = ?
        ");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Mengambil seluruh riwayat peminjaman untuk laporan
    public function getSemuaRiwayat() {
        $sql = "
            SELECT p.*, u.nama, a.nama_alat
            FROM peminjaman p
            JOIN pengguna u ON p.id_pengguna = u.id_pengguna
            JOIN alat a ON p.id_alat = a.id_alat
            ORDER BY p.id_peminjaman DESC
        ";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
