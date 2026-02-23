<?php

class PenggunaModel {
    private $db;

    // Inisialisasi koneksi database
    public function __construct($db) {
        $this->db = $db;
    }

    // Mengambil seluruh data pengguna
    public function getAll() {
        $result = $this->db->query("SELECT * FROM pengguna");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil data pengguna berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM pengguna WHERE id_pengguna = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $data;
    }

    // Menambahkan pengguna baru ke database
    public function insert($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO pengguna (nama, username, password, role) 
             VALUES (?, ?, ?, ?)"
        );

        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt->bind_param(
            "ssss",
            $data['nama'],
            $data['username'],
            $passwordHash,
            $data['role']
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Memperbarui data pengguna berdasarkan ID
    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE pengguna 
             SET nama = ?, username = ?, role = ? 
             WHERE id_pengguna = ?"
        );

        $stmt->bind_param(
            "sssi",
            $data['nama'],
            $data['username'],
            $data['role'],
            $id
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Menghapus data pengguna berdasarkan ID
    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM pengguna WHERE id_pengguna = ?"
        );
        $stmt->bind_param("i", $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Mengambil data pengguna berdasarkan username
    public function getByUsername($username) {
        $stmt = $this->db->prepare(
            "SELECT * FROM pengguna WHERE username = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

}
