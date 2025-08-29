<?php
include '../koneksi.php'; // sesuaikan path ke koneksi.php kamu
$message = '';
$showChangeForm = false;
$email = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Jika form pertama (cek email)
    if (isset($_POST['check_email'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $query = "SELECT * FROM admin WHERE email = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $showChangeForm = true; // tampilkan form ubah password
        } else {
            $message = "<div class='alert error'>Email tidak ditemukan!</div>";
        }
    }

    // Jika form kedua (ubah password langsung)
    if (isset($_POST['change_password'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
        $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

        // Validasi konfirmasi password
        if ($new_password !== $confirm_password) {
            $message = "<div class='alert error'>Konfirmasi password tidak cocok!</div>";
            $showChangeForm = true;
        } else {
           

            // Update password di database
            $update = "UPDATE admin SET password = '$new_password' WHERE email = '$email'";
            if (mysqli_query($conn, $update)) {
                $message = "<div class='alert success'>Password berhasil diubah!</div>";
                $showChangeForm = false;
            } else {
                $message = "<div class='alert error'>Terjadi kesalahan saat mengubah password.</div>";
                $showChangeForm = true;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Password</title>
<style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #0f4c75, #3282b8, #bbe1fa); /* gradasi biru laut */
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .container {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      width: 100%;
      max-width: 400px;
      border-radius: 15px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
      animation: fadeIn 0.6s ease;
      border-top: 5px solid #3282b8;
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #0f4c75;
    }
    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #aad8d3;
      border-radius: 6px;
      background-color: #f0f9ff;
    }
    input:focus {
      border-color: #1b6ca8;
      outline: none;
      box-shadow: 0 0 0 3px rgba(27, 108, 168, 0.25);
    }
    button {
      width: 100%;
      padding: 12px;
      border: none;
      background: linear-gradient(90deg, #1b6ca8, #0f4c75);
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: linear-gradient(90deg, #145374, #0b3c5d);
    }
    .back-button {
      display: block;
      text-align: center;
      margin-top: 10px;
      padding: 10px;
      background-color: #3282b8;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background 0.3s ease;
    }
    .back-button:hover {
      background-color: #0f4c75;
    }
    .alert {
      margin-top: 20px;
      padding: 12px;
      border-radius: 6px;
      text-align: center;
      font-size: 15px;
    }
    .success {
      background-color: #d1f7e0;
      color: #1b5e20;
      border: 1px solid #a5d6a7;
    }
    .error {
      background-color: #ffe6e6;
      color: #b71c1c;
      border: 1px solid #ef9a9a;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-10px);}
      to {opacity: 1; transform: translateY(0);}
    }
</style>

</head>
<body>

<div class="container">
  <h2>Ubah Password</h2>

  <?php if (!$showChangeForm): ?>
  <!-- Form Cek Email -->
  <form method="POST">
    <input type="email" name="email" placeholder="Masukkan email anda" required>
    <button type="submit" name="check_email">Lanjut</button>
    <a href="index.php" class="back-button">Kembali</a>
  </form>
  <?php else: ?>
  <!-- Form Ubah Password Baru -->
  <form method="POST">
    <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
    <input type="password" name="new_password" placeholder="Password Baru" required>
    <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
    <button type="submit" name="change_password">Simpan Password</button>
    <a href="index.php" class="back-button">Kembali</a>
  </form>
  <?php endif; ?>

  <?= $message ?>
</div>

</body>
</html>