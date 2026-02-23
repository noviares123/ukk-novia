<?php

// Class dasar controller untuk memanggil model dan view
class Controller {

    // Memuat model dan mengembalikan objek model
    public function model($model) {
        require_once __DIR__ . '/../models/' . $model . '.php';
        return new $model($GLOBALS['conn']);
    }

    // Memuat view dan mengirimkan data ke dalamnya
    public function view($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
    }
}
