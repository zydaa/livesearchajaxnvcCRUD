<?php
require_once "../../controllers/MahasiswaController.php";
$controller = new MahasiswaController();

$mhs = null;
if (isset($_GET['nim'])) {
    $mhs = $controller->detail($_GET['nim']);
}

if (!$mhs) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Koreksi Mahasiswa</title>
    <link class="text" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container" style="max-width: 500px;">
    <h2 class="mb-4">Koreksi Data Mahasiswa</h2>
    
    <form action="../../controllers/edit_proses.php" method="POST">
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" class="form-control" id="nim" name="nim" value="<?= $mhs['nim']; ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= $mhs['nama']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="jurusan" class="form-label">Jurusan</label>
            <input type="text" class="form-control" id="jurusan" name="jurusan" value="<?= $mhs['jurusan']; ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>