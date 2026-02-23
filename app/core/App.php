<?php

// Class utama untuk mengatur routing URL ke controller, method, dan parameter
class App {
    protected $controller = 'AuthController'; // Controller default
    protected $method = 'index'; // Method default
    protected $params = []; // Parameter URL

    // Constructor untuk memproses URL dan menjalankan controller yang sesuai
    public function __construct() {
        $url = $this->parseURL();

        // Menentukan controller berdasarkan URL
        if (!empty($url[0]) && file_exists(__DIR__ . '/../controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }

        // Memanggil file controller dan membuat objeknya
        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Menentukan method berdasarkan URL
        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        // Menyimpan parameter URL
        $this->params = $url ? array_values($url) : [];

        // Menjalankan method controller dengan parameter
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    // Memecah URL menjadi array controller, method, dan parameter
    public function parseURL() {
        if (isset($_GET['url'])) {
            return explode('/', trim($_GET['url'], '/'));
        }
        return [];
    }
}
