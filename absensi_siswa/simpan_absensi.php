<?php
header('Content-Type: application/json');
ob_clean();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama   = $_POST['nama'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($nama === '' || $status === '') {
        echo json_encode(["status" => "error", "pesan" => "Data tidak lengkap"]);
        exit;
    }

    $stmt = $koneksi->prepare("SELECT id FROM siswa WHERE nama=?");
    $stmt->bind_param("s", $nama);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $siswa_id = $row['id'];
        $tanggal  = date("Y-m-d");
        $waktu    = date("Y-m-d H:i:s");

        $cek = $koneksi->prepare("SELECT id FROM absensi WHERE siswa_id=? AND tanggal=?");
        $cek->bind_param("is", $siswa_id, $tanggal);
        $cek->execute();
        $hasilCek = $cek->get_result();

        if ($hasilCek->num_rows > 0) {
            echo json_encode(["status" => "error", "pesan" => "❌ $nama sudah absen hari ini"]);
            exit;
        }

        $insert = $koneksi->prepare("INSERT INTO absensi (siswa_id, status, tanggal, waktu) VALUES (?,?,?,?)");
        $insert->bind_param("isss", $siswa_id, $status, $tanggal, $waktu);

        if ($insert->execute()) {
            echo json_encode(["status" => "sukses", "pesan" => "✅ Absensi $nama berhasil disimpan"]);
        } else {
            echo json_encode(["status" => "error", "pesan" => "Gagal simpan data"]);
        }
    } else {
        echo json_encode(["status" => "error", "pesan" => "Siswa tidak ditemukan"]);
    }
} else {
    echo json_encode(["status" => "error", "pesan" => "Metode request tidak valid"]);
}
?>