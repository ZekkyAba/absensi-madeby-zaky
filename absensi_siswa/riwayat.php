<?php
header('Content-Type: application/json');
include "koneksi.php";

$sql = "SELECT a.id, s.nama, a.status, a.tanggal, a.waktu 
        FROM absensi a
        JOIN siswa s ON a.siswa_id = s.id
        ORDER BY a.tanggal DESC, a.waktu DESC";
$result = $koneksi->query($sql);
$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}
echo json_encode(["status" => "sukses", "data" => $data]);
?>