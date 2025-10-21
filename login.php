<?php
session_start();
include 'config.php';
$err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Ambil user - GUNAKAN id_user bukan id
    $stmt = mysqli_prepare($conn, "SELECT id_user, username, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id_user, $uname, $pw_db);
    
    if (mysqli_stmt_fetch($stmt)) {
        // Bandingkan password
        if ($password === $pw_db) {
            $_SESSION['id_user'] = $id_user;
            $_SESSION['username'] = $uname;
            header("Location: index.php");
            exit;
        } else {
            $err = "Username atau password salah.";
        }
    } else {
        $err = "Username atau password salah.";
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container" style="max-width:480px">
        <h2>Login</h2>
        <?php if ($err): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
        
        <p class="mt-3">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        <p><a href="index.php">⬅ Kembali ke Home</a></p>
    </div>
</body>
</html>