<?php
session_start();
include 'config.php';
$err = '';
$success = '';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validasi input
    if (empty($username) || empty($password)) {
        $err = "Username dan password tidak boleh kosong.";
    } elseif (strlen($password) < 6) {
        $err = "Password minimal 6 karakter.";
    } else {
        // Cek apakah username sudah ada
        $stmt = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $err = "Username sudah terdaftar. Silakan gunakan username lain.";
        } else {
            // Hash password untuk keamanan (ATAU gunakan plaintext jika mau sama seperti login)
            // Pilih salah satu:
            
            // OPSI 1: Dengan hash (Lebih aman - DIREKOMENDASIKAN)
            // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // OPSI 2: Plaintext (Sesuai login.php Anda saat ini)
            $hashed_password = $password;

            // Insert user baru
            $stmt_insert = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt_insert, "ss", $username, $hashed_password);
            
            if (mysqli_stmt_execute($stmt_insert)) {
                $success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
            } else {
                $err = "Terjadi kesalahan. Silakan coba lagi.";
            }
            mysqli_stmt_close($stmt_insert);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - WebVito</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary text-light">
  <div class="container mt-5">
    <div class="card mx-auto p-4" style="max-width: 400px;">
      <h3 class="text-center text-dark">Register</h3>
      
      <?php if ($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
      <?php endif; ?>
      
      <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="text" name="username" class="form-control my-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control my-2" placeholder="Password" required>
        <button class="btn btn-success w-100" name="register">Register</button>
      </form>
      <p class="text-center mt-3 text-dark">Sudah punya akun? <a href="login.php">Login</a></p>
      <p class="text-center"><a href="index.php">⬅ Kembali ke Home</a></p>
    </div>
  </div>
</body>
</html>