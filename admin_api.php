<?php
require_once 'config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            getAdmin($_GET['id']);
        } else {
            getAllAdmin();
        }
        break;
    case 'POST':
        createAdmin($input);
        break;
    case 'PUT':
        updateAdmin($input);
        break;
    case 'DELETE':
        deleteAdmin($_GET['id']);
        break;
}

function getAllAdmin() {
    global $conn;
    $result = $conn->query("SELECT id, username, nama_lengkap, email, role, created_at FROM admin");
    $admin = [];
    while($row = $result->fetch_assoc()) {
        $admin[] = $row;
    }
    echo json_encode($admin);
}

function createAdmin($data) {
    global $conn;
    $password = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin (username, password, nama_lengkap, email, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $data['username'], $password, $data['nama_lengkap'], $data['email'], $data['role']);
    
    if($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Admin berhasil ditambahkan"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal menambahkan admin"]);
    }
}
?>