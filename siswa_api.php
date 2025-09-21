<?php
require_once 'config.php';
header('Content-Type: application/json');

function getAllSiswa() {
    global $conn;
    $result = $conn->query("SELECT * FROM siswa WHERE status = 'aktif' ORDER BY kelas, nama_lengkap");
    $siswa = [];
    while($row = $result->fetch_assoc()) {
        $siswa[] = $row;
    }
    echo json_encode($siswa);
}

function getSiswaByKelas($kelas) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE kelas = ? AND status = 'aktif' ORDER BY nama_lengkap");
    $stmt->bind_param("s", $kelas);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $siswa = [];
    while($row = $result->fetch_assoc()) {
        $siswa[] = $row;
    }
    echo json_encode($siswa);
}

function createSiswa($data) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO siswa (nis, nama_lengkap, kelas, jurusan, jenis_kelamin, tanggal_lahir, alamat, no_telepon, email, nama_wali, no_telepon_wali) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $data['nis'], $data['nama_lengkap'], $data['kelas'], $data['jurusan'], $data['jenis_kelamin'], $data['tanggal_lahir'], $data['alamat'], $data['no_telepon'], $data['email'], $data['nama_wali'], $data['no_telepon_wali']);
    
    if($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Data siswa berhasil ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menambahkan data siswa"]);
    }
}
?>