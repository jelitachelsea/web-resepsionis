<?php
include '../koneksi.php'; // Pastikan file koneksi ada di folder parent

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Cek apakah email ada dalam database
    $query = "SELECT * FROM admin WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Email ditemukan
        echo "<script>alert('Email ditemukan! Silakan hubungi admin untuk reset password.'); window.location='login.php';</script>";
    } else {
        // Email tidak ditemukan
        echo "<script>alert('Email tidak ditemukan!'); window.location='lupa_pass.php';</script>";
    }
} else {
    header("Location: lupa_pass.php");
    exit();
}
?>
