<?php

// Model untuk mengelola data alat olahraga
class AlatModel {

    // Menyimpan koneksi database
    private $db;

    // Menginisialisasi koneksi database
    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    // Mengambil semua data alat beserta nama kategorinya
    public function getAll() {
        $stmt = $this->db->prepare(
            "SELECT a.*, k.nama_kategori 
             FROM alat a 
             LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
             WHERE a.deleted_at IS NULL
             ORDER BY a.nama_alat"
        );
        $stmt->execute();

        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $data;
    }

    // Menambahkan data alat baru ke database
    public function insert($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO alat (nama_alat, kondisi, stok) 
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "ssi",
            $data['nama_alat'],
            $data['kondisi'],
            $data['stok']
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Memperbarui data alat berdasarkan ID
    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE alat 
             SET nama_alat = ?, kondisi = ?, stok = ? 
             WHERE id_alat = ?"
        );

        $stmt->bind_param(
            "ssii",
            $data['nama_alat'],
            $data['kondisi'],
            $data['stok'],
            $id
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Menghapus data alat berdasarkan ID
    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM alat WHERE id_alat = ?"
        );

        $stmt->bind_param("i", $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Mengambil satu data alat berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM alat WHERE id_alat = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data;
    }
}
