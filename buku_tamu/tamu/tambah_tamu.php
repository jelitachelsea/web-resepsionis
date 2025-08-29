<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $instansi  = mysqli_real_escape_string($conn, $_POST['instansi']);
    $keperluan = mysqli_real_escape_string($conn, $_POST['keperluan']);

    // Tanggal & waktu otomatis sesuai server
    $tanggal = date('Y-m-d');
    $waktu   = date('H:i:s');

    // Simpan ke database
    $query = "INSERT INTO tamu (nama, instansi, keperluan, tanggal, waktu)
              VALUES ('$nama', '$instansi', '$keperluan', '$tanggal', '$waktu')";

    if (mysqli_query($conn, $query)) {
        header("Location: tamu.php"); // kembali ke daftar tamu
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tamu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-4">Tambah Data Tamu</h2>
    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Instansi</label>
            <input type="text" name="instansi" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Keperluan</label>
            <textarea name="keperluan" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="tamu.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
