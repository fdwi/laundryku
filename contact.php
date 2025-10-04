<?php
// contact.php - Handler untuk Contact Messages
require_once 'config.php';

header('Content-Type: application/json');

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// CREATE - Simpan pesan contact
if ($action === 'send_message') {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $message = clean_input($_POST['message']);
    
    $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Pesan berhasil dikirim!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengirim pesan: ' . $conn->error]);
    }
}

// READ - Get all messages (admin only)
elseif ($action === 'get_all') {
    if (!is_logged_in() || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    
    $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $messages = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
    }
    
    echo json_encode(['success' => true, 'data' => $messages]);
}

// MARK AS READ - Tandai pesan sudah dibaca (admin only)
elseif ($action === 'mark_read') {
    if (!is_logged_in() || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    
    $id = clean_input($_POST['id']);
    
    $sql = "UPDATE contact_messages SET is_read = TRUE WHERE id = $id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Pesan ditandai sudah dibaca']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupdate: ' . $conn->error]);
    }
}

// DELETE - Hapus pesan (admin only)
elseif ($action === 'delete') {
    if (!is_logged_in() || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    
    $id = clean_input($_POST['id']);
    
    $sql = "DELETE FROM contact_messages WHERE id = $id";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Pesan berhasil dihapus!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus pesan: ' . $conn->error]);
    }
}

$conn->close();
?>