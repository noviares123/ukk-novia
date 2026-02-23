<?php
// File ini digunakan untuk mengelola koneksi database MySQL

class Database {

    // Menyimpan alamat host database
    private $host = "localhost";

    // Menyimpan username database
    private $user = "root";

    // Menyimpan password database
    private $pass = "";

    // Menyimpan nama database yang digunakan
    private $db = "peminjaman_peralatan_olahraga";

    // Menyimpan objek koneksi database
    public $conn;

    // Constructor dijalankan otomatis saat class Database dipanggil
    public function __construct() {

        // Membuat koneksi ke database menggunakan MySQLi
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        // Mengecek apakah koneksi database gagal
        if ($this->conn->connect_error) {
            // Menghentikan program jika koneksi gagal
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }

        // Mengatur charset UTF-8 agar data teks tersimpan dengan benar
        $this->conn->set_charset("utf8");
    }

    // Destructor tidak digunakan agar koneksi tetap aktif selama aplikasi berjalan
    // public function __destruct() {
    //     if ($this->conn) {
    //         $this->conn->close();
    //     }
    // }
}