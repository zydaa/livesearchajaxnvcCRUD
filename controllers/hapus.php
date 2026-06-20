<?php
require_once "MahasiswaController.php";

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    
    $controller = new MahasiswaController();
    $result = $controller->hapus($nim);

    if ($result) {
        echo "<script>alert('Data berhasil dihapus!'); window.location.href='../views/mahasiswa/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal dihapus!'); window.location.href='../views/mahasiswa/index.php';</script>";
    }
}
?>