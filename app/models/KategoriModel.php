<?php

// Model untuk mengelola data kategori alat
class KategoriModel {

    // Menyimpan koneksi database
    private $db;

    // Menerima dan menyimpan koneksi database
    public function __construct($db) {
        $this->db = $db;
    }

    // Mengambil semua data kategori
    public function getAll() {
        $stmt = $this->db->prepare(
            "SELECT * FROM kategori"
        );
        $stmt->execute();

        $data = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $data;
    }

    // Mengambil satu kategori berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM kategori WHERE id_kategori = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data;
    }

    // Menambahkan kategori baru ke database
    public function insert($nama_kategori) {
        $stmt = $this->db->prepare(
            "INSERT INTO kategori (nama_kategori) VALUES (?)"
        );
        $stmt->bind_param("s", $nama_kategori);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Memperbarui nama kategori berdasarkan ID
    public function update($id, $nama_kategori) {
        $stmt = $this->db->prepare(
            "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?"
        );
        $stmt->bind_param("si", $nama_kategori, $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Menghapus kategori berdasarkan ID
    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM kategori WHERE id_kategori = ?"
        );
        $stmt->bind_param("i", $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
}
