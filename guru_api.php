<?php
require_once 'config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

function getAllGuru() {
    global $conn;
    $result = $conn->query("SELECT * FROM guru WHERE status = 'aktif' ORDER BY nama_lengkap");
    $guru = [];
    while($row = $result->fetch_assoc()) {
        $guru[] = $row;
    }
    echo json_encode($guru);
}

function createGuru($data) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO guru (nip, nama_lengkap, email, no_telepon, alamat, mata_pelajaran, jenis_kelamin, tanggal_lahir) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $data['nip'], $data['nama_lengkap'], $data['email'], $data['no_telepon'], $data['alamat'], $data['mata_pelajaran'], $data['jenis_kelamin'], $data['tanggal_lahir']);
    
    if($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Data guru berhasil ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menambahkan data guru"]);
    }
}

function updateGuru($data) {
    global $conn;
    $stmt = $conn->prepare("UPDATE guru SET nama_lengkap=?, email=?, no_telepon=?, alamat=?, mata_pelajaran=?, jenis_kelamin=?, tanggal_lahir=? WHERE id=?");
    $stmt->bind_param("sssssssi", $data['nama_lengkap'], $data['email'], $data['no_telepon'], $data['alamat'], $data['mata_pelajaran'], $data['jenis_kelamin'], $data['tanggal_lahir'], $data['id']);
    
    if($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Data guru berhasil diupdate"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal mengupdate data guru"]);
    }
}
?>