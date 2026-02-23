<?php

class PeminjamModel {
    private $db;

    // Inisialisasi koneksi database
    public function __construct() {
        $this->db = new Database;
    }

    // Menyimpan pengajuan peminjaman baru oleh pengguna
    public function tambahPengajuan($data) {
        $query = "INSERT INTO peminjaman 
                  (id_pengguna, id_alat, tanggal_pinjam, total_item, status)
                  VALUES (:id_pengguna, :id_alat, :tanggal_pinjam, :total_item, 'pending')";

        $this->db->query($query);
        $this->db->bind('id_pengguna', $_SESSION['id_pengguna']);
        $this->db->bind('id_alat', $data['id_alat']);
        $this->db->bind('tanggal_pinjam', $data['tanggal_pinjam']);
        $this->db->bind('total_item', $data['total_item']);
        $this->db->execute();
    }

    // Mengambil riwayat peminjaman milik pengguna
    public function getRiwayatSaya($id) {
        $query = "SELECT p.*, a.nama_alat 
                  FROM peminjaman p
                  JOIN alat a ON p.id_alat = a.id_alat
                  WHERE p.id_pengguna = :id";

        $this->db->query($query);
        $this->db->bind('id', $id);
        return $this->db->resultSet();
    }
}
