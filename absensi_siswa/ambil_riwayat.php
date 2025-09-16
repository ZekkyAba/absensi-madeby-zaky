<?php
include "koneksi.php"; // koneksi ke database

header("Content-Type: application/json; charset=UTF-8");

// Query ambil semua riwayat absensi
$sql = "SELECT a.id, s.nama, a.status, a.tanggal, a.waktu 
        FROM absensi a 
        JOIN siswa s ON a.siswa_id = s.id 
        ORDER BY a.tanggal DESC, a.waktu DESC";

$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Kirim data dalam format JSON
echo json_encode($data, JSON_PRETTY_PRINT);
?>