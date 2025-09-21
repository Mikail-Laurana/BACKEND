<?php
session_start();
require_once 'config.php';
header('Content-Type: application/json');

function login($username, $password) {
    global $conn;
    $stmt = $conn->prepare("SELECT id, username, password, nama_lengkap, role FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            echo json_encode([
                "status" => "success",
                "message" => "Login berhasil",
                "user" => [
                    "id" => $user['id'],
                    "username" => $user['username'],
                    "nama_lengkap" => $user['nama_lengkap'],
                    "role" => $user['role']
                ]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Password salah"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Username tidak ditemukan"]);
    }
}

function logout() {
    session_destroy();
    echo json_encode(["status" => "success", "message" => "Logout berhasil"]);
}

function checkAuth() {
    if(!isset($_SESSION['user_id'])) {
        echo json_encode(["status" => "error", "message" => "Unauthorized"]);
        exit;
    }
}
?>