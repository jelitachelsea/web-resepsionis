<?php
session_start();
include '../koneksi.php'; // Pastikan file koneksi database tersedia

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($email) && !empty($username) && !empty($password)) {
        // Cek apakah email atau username sudah terdaftar
        $cek_query = "SELECT * FROM admin WHERE email = '$email' OR username = '$username'";
        $cek_result = mysqli_query($conn, $cek_query);

        if (mysqli_num_rows($cek_result) > 0) {
            echo "<script>alert('Akun dengan email atau username ini sudah ada. Tidak bisa ditambahkan!');</script>";
        } else {
            

            // Simpan data admin baru
            $query = "INSERT INTO admin (email, username, password, level) VALUES ('$email', '$username', '$password','off' )";
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Admin berhasil ditambahkan!'); window.location.href='t_admin.php';</script>";
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        }
    } else {
        echo "<script>alert('Semua field harus diisi!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #83a4d4, #b6fbff);
            padding: 30px;
            font-family: Arial, sans-serif;
        }
        .form-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="container form-container">
    <h4 class="mb-4">Tambah Admin</h4>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" name= submit>Submit</button>
        <a href="t_admin.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>