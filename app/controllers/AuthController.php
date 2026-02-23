<?php
// Controller ini menangani proses autentikasi pengguna (login dan logout)

class AuthController extends Controller {

    // Menampilkan halaman login
    public function index() {
        $this->view('auth/login');
    }

    // Memproses login pengguna berdasarkan username dan password
    public function login() {

        // Memastikan request yang diterima adalah POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASEURL . "/auth");
            exit;
        }

        // Mengambil data username dan password dari form
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Mengambil data pengguna berdasarkan username
        $user = $this->model('PenggunaModel')->getByUsername($username);

        // Memverifikasi password dan membuat session jika berhasil
        if ($user && password_verify($password, $user['password'])) {

            // Menyimpan data login ke dalam session
            $_SESSION['login'] = true;
            $_SESSION['id_pengguna'] = $user['id_pengguna'];
            $_SESSION['nama'] = $user['nama'];
            $role = strtolower(trim($user['role']));
            $_SESSION['role'] = $role;

            // Mencatat aktivitas login ke log sistem
            $logModel = $this->model('LogModel');
            $logModel->addLog($user['id_pengguna'], $user['nama'], "Login ke sistem sebagai " . ucfirst($role));

            // Mengarahkan pengguna ke dashboard sesuai role
            $this->redirectToDashboard($role);

        } else {
            // Menampilkan pesan jika login gagal
            echo "<script>
                alert('Username atau Password salah!');
                window.location='" . BASEURL . "/auth';
            </script>";
        }
    }

    // Mengarahkan pengguna ke dashboard sesuai dengan role
    private function redirectToDashboard($role) {
        $routes = [
            'admin' => BASEURL . "/admin/dashboard",
            'petugas' => BASEURL . "/petugas/dashboard",
            'peminjam' => BASEURL . "/peminjam/dashboard"
        ];

        $url = $routes[$role] ?? BASEURL . "/auth";
        header("Location: " . $url);
        exit;
    }

    // Menghapus session pengguna dan mengarahkan kembali ke halaman login
    public function logout() {

        // Mencatat aktivitas logout sebelum session dihapus
        if (isset($_SESSION['id_pengguna']) && isset($_SESSION['nama'])) {
            $logModel = $this->model('LogModel');
            $logModel->addLog($_SESSION['id_pengguna'], $_SESSION['nama'], "Logout dari sistem");
        }

        session_destroy();
        header("Location: " . BASEURL . "/auth");
        exit;
    }
}
