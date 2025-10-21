<?php
// get_flavor_data.php

session_start();
include 'config.php'; 

header('Content-Type: application/json');

// Inisialisasi data user
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : 0;

// Mulai Array JSON Hasil
$response = [
    'is_logged_in' => $is_logged_in, // Tambah status login
    'flavors' => [],
    'user_voted_ids' => []
];

// Cek koneksi dan ambil data
if (@$conn) {
    // 1. Ambil data rasa dan vote
    $sql_flavors = "SELECT id_flavor, flavor_name, votes FROM flavors ORDER BY votes DESC";
    $result_flavors = $conn->query($sql_flavors);

    if ($result_flavors && $result_flavors->num_rows > 0) {
        while($row = $result_flavors->fetch_assoc()) {
            $response['flavors'][] = [
                'id' => (int)$row['id_flavor'],
                'name' => $row['flavor_name'],
                'votes' => (int)$row['votes'] 
            ];
        }
        $result_flavors->close();
    }

    // 2. Ambil riwayat vote user yang sedang login
    if ($is_logged_in && $user_id > 0) {
        $sql_history = "SELECT flavor_id FROM votes_history WHERE user_id = ?";
        // Menggunakan prepared statement untuk keamanan
        if ($stmt_history = $conn->prepare($sql_history)) {
            $stmt_history->bind_param("i", $user_id);
            $stmt_history->execute();
            $result_history = $stmt_history->get_result();

            while($row_history = $result_history->fetch_assoc()) {
                // Menyimpan ID rasa yang sudah di-vote user
                $response['user_voted_ids'][] = (int)$row_history['flavor_id'];
            }
            $stmt_history->close();
        }
    }
    
    $conn->close();
}

// Kembalikan data dalam format JSON
echo json_encode($response, JSON_NUMERIC_CHECK);
?>