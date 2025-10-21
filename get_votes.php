<?php
// get_votes.php
// File ini hanya mengeluarkan data JSON untuk Chart.js

header('Content-Type: application/json');

// --- KONEKSI DATABASE ---
include 'config.php'; 

$data = [
    'labels' => [],
    'votes' => []
];

// Pastikan koneksi berhasil sebelum query
if (isset($conn) && !$conn->connect_error) {
    // Query untuk mengambil nama rasa dan votes terbaru
    $sql = "SELECT flavor_name, votes FROM flavors ORDER BY votes DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data['labels'][] = htmlspecialchars($row['flavor_name']);
            // Penting: Pastikan votes diubah ke tipe integer/number
            $data['votes'][] = (int)$row['votes']; 
        }
    }
    // Tidak perlu $conn->close() di sini, karena PHP akan menutupnya secara otomatis
}

// Kembalikan data dalam format JSON
echo json_encode($data);
?>