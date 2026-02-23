<?php
/**
 * Init.php - Inisialisasi Aplikasi
 * File ini memuat semua konfigurasi, koneksi database, dan core MVC
 */

// Start session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load konfigurasi
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/koneksi.php';

// Inisialisasi database dan set global variable untuk kompatibilitas
$db = new Database();
$GLOBALS['conn'] = $db->conn;

// Load core MVC
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/App.php';

// Autoload untuk controllers dan models
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . "/controllers/$class.php",
        __DIR__ . "/models/$class.php"
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});
