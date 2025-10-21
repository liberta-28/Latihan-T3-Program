<?php
// vote.php

session_start();
include 'config.php'; 

// 1. Cek apakah user sudah login dan memiliki user_id di session
// Asumsi ID user disimpan di $_SESSION['user_id'] saat login
if (!isset($_SESSION['user_id'])) {
    // Redirect ke login jika belum login
    header("Location: login.php?redirect_to=index.php"); // Tambahkan redirect
    exit();
}

if (isset($_POST['flavor_id'])) {
    $user_id = $_SESSION['user_id']; 
    $flavor_id = (int)$_POST['flavor_id'];
    
    // Periksa validitas ID
    if ($flavor_id <= 0) {
        header("Location: index.php?vote_status=error_invalid#About");
        exit();
    }

    // Menggunakan Transaction untuk memastikan konsistensi
    $conn->begin_transaction();
    $vote_success = false;
    $already_voted = false;

    try {
        // LANGKAH 1: Cek apakah user sudah pernah vote rasa ini di tabel history
        $check_sql = "SELECT id FROM votes_history WHERE user_id = ? AND flavor_id = ?";
        $stmt_check = $conn->prepare($check_sql);
        $stmt_check->bind_param("ii", $user_id, $flavor_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            // User SUDAH PERNAH vote rasa ini
            $already_voted = true;
            $conn->rollback(); 
        } else {
            // User BELUM vote, lanjutkan ke transaksi

            // LANGKAH 2: Masukkan catatan vote baru ke votes_history
            $insert_history_sql = "INSERT INTO votes_history (user_id, flavor_id) VALUES (?, ?)";
            $stmt_insert = $conn->prepare($insert_history_sql);
            $stmt_insert->bind_param("ii", $user_id, $flavor_id);
            $stmt_insert->execute();
            
            // LANGKAH 3: Tambahkan hitungan vote di tabel flavors
            $update_flavors_sql = "UPDATE flavors SET votes = votes + 1 WHERE id_flavor = ?";
            $stmt_update = $conn->prepare($update_flavors_sql);
            $stmt_update->bind_param("i", $flavor_id);
            $stmt_update->execute();

            // Jika semua langkah berhasil, COMMIT
            $conn->commit();
            $vote_success = true;
        }

    } catch (Exception $e) {
        // Jika ada kesalahan (misalnya database error), ROLLBACK
        $conn->rollback();
        // echo "Error: " . $e->getMessage(); // Untuk debugging
    }

    // Redirect berdasarkan status vote
    if ($already_voted) {
        header("Location: index.php?vote_status=error_already_voted#About");
    } elseif ($vote_success) {
        header("Location: index.php?vote_status=success#About");
    } else {
        header("Location: index.php?vote_status=error#About");
    }
    
    $conn->close();
    exit();

} else {
    // Jika tidak ada ID rasa, redirect ke homepage
    header("Location: index.php");
    exit();
}
?>