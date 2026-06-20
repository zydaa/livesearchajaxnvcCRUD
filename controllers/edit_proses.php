<?php
require_once "MahasiswaController.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $controller = new MahasiswaController();
    $result = $controller->koreksi($nim, $nama, $jurusan);

    if ($result) {
        echo "<script>alert('Data berhasil diubah!'); window.location.href='../views/mahasiswa/index.php';</script>";
    } else {
        echo "<script>alert('Data gagal atau tidak ada perubahan!'); window.location.href='../views/mahasiswa/index.php';</script>";
    }
}
?>