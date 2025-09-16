<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_absensi";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "error",
        "pesan"  => "Koneksi database gagal: " . $koneksi->connect_error
    ]);
    exit;
}
?>