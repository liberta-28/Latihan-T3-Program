<?php
include 'config.php';

if (isset($_GET['username'])) {
    $username = $_GET['username'];

    $stmt = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    // Jika ketemu, berarti sudah dipakai
    $isAvailable = mysqli_stmt_num_rows($stmt) === 0;

    echo json_encode(['available' => $isAvailable]);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
