<?php
require_once __DIR__ . "/../config/Database.php"; 
require_once __DIR__ . "/../models/Mahasiswa.php";

class MahasiswaController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->model = new Mahasiswa($db);
    }
    
    public function index($keyword = "") {
        return $this->model->getMahasiswa($keyword);
    } 
    public function tambah($nim, $nama, $jurusan) {
        return $this->model->tambahData($nim, $nama, $jurusan);
    }

    public function detail($nim) {
        return $this->model->getMahasiswaByNim($nim);
    }

    public function koreksi($nim, $nama, $jurusan) {
        return $this->model->koreksiData($nim, $nama, $jurusan);
    }

    public function hapus($nim) {
        return $this->model->hapusData($nim);
    }

} 
?>