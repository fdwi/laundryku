<?php
// users.php - CRUD Operations untuk Users
require_once 'config.php';

header('Content-Type: application/json');

// Cek apakah user sudah login
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Cek apakah user adalah admin
if ($_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin only.']);
    exit();
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// READ - Get all users
if ($action === 'get_all') {
    $sql = "SELECT id, name, email, phone, role, created_at FROM users ORDER BY id ASC";
    $result = $conn->query($sql);
    
    $users = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $users]);
}

// CREATE - Tambah user baru
elseif ($action === 'create') {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $password = $_POST['password'];
    $role = clean_input($_POST['role']);
    
    // Cek email duplikat
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar!']);
        exit();
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (name, email, phone, password, role) VALUES ('$name', '$email', '$phone', '$hashed_password', '$role')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'User berhasil ditambahkan!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan user: ' . $conn->error]);
    }
}

// UPDATE - Edit user
elseif ($action === 'update') {
    $id = clean_input($_POST['id']);
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $role = clean_input($_POST['role']);
    
    // Cek email duplikat (kecuali email sendiri)
    $check = $conn->query("SELECT id FROM users WHERE email = '$email' AND id != $id");
    if ($check->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email sudah digunakan user lain!']);
        exit();
    }
    
    $sql = "UPDATE users SET name='$name', email='$email', phone='$phone', role='$role'";
    
    // Update password jika diisi
    if (!empty($_POST['password'])) {
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql .= ", password='$hashed_password'";
    }
    
    $sql .= " WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'User berhasil diupdate!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupdate user: ' . $conn->error]);
    }
}

// DELETE - Hapus user
elseif ($action === 'delete') {
    $id = clean_input($_POST['id']);
    
    // Tidak boleh hapus user dengan id 1 (admin)
    if ($id == 1) {
        echo json_encode(['success' => false, 'message' => 'Admin default tidak dapat dihapus!']);
        exit();
    }
    
    $sql = "DELETE FROM users WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'User berhasil dihapus!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus user: ' . $conn->error]);
    }
}

// GET ONE - Get user by ID
elseif ($action === 'get_one') {
    $id = clean_input($_GET['id']);
    
    $sql = "SELECT id, name, email, phone, role FROM users WHERE id=$id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $user]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
    }
}

$conn->close();
?>