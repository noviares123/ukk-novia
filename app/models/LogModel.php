<?php

// Model untuk mencatat dan mengambil log aktivitas pengguna
class LogModel {

    // Menyimpan koneksi database
    private $db;

    // Membuat koneksi database saat model dipanggil
    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    // Mengambil seluruh log aktivitas untuk laporan atau export
    public function getLogs() {
        $sql = "SELECT * FROM log_aktivitas ORDER BY waktu DESC";
        $result = mysqli_query($this->db, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Mengambil log aktivitas terbaru dengan batas jumlah tertentu
    public function getLogsLimit($limit = 50) {
        $stmt = mysqli_prepare(
            $this->db,
            "SELECT * FROM log_aktivitas ORDER BY waktu DESC LIMIT ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $limit);
        mysqli_stmt_execute($stmt);

        return mysqli_fetch_all(
            mysqli_stmt_get_result($stmt),
            MYSQLI_ASSOC
        );
    }
    
    // Menyimpan aktivitas pengguna ke dalam tabel log
    public function addLog($id_pengguna, $nama_pengguna, $aktivitas) {
        $stmt = mysqli_prepare(
            $this->db,
            "INSERT INTO log_aktivitas (id_pengguna, nama_pengguna, aktivitas, waktu)
             VALUES (?, ?, ?, NOW())"
        );
        mysqli_stmt_bind_param($stmt, "iss", $id_pengguna, $nama_pengguna, $aktivitas);
        return mysqli_stmt_execute($stmt);
    }
}
