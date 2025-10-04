<?php
// orders.php - Handler untuk Orders
require_once 'config.php';

header('Content-Type: application/json');

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// CREATE - Tambah order baru
if ($action === 'create') {
    $user_id = is_logged_in() ? $_SESSION['user_id'] : null;
    $customer_name = clean_input($_POST['customer_name']);
    $phone = clean_input($_POST['phone']);
    $address = clean_input($_POST['address']);
    $service = clean_input($_POST['service']);
    $weight = clean_input($_POST['weight']);
    $notes = clean_input($_POST['notes']);
    
    $price_per_kg = 0;
    if (strpos($service, '5.000') !== false) $price_per_kg = 5000;
    elseif (strpos($service, '7.000') !== false) $price_per_kg = 7000;
    elseif (strpos($service, '4.000') !== false) $price_per_kg = 4000;
    
    $total_price = $price_per_kg * $weight;
    
    $sql = "INSERT INTO orders (user_id, customer_name, phone, address, service, weight, total_price, notes) 
            VALUES (" . ($user_id ? $user_id : "NULL") . ", '$customer_name', '$phone', '$address', '$service', '$weight', '$total_price', '$notes')";
    
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dibuat!', 'order_id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal membuat pesanan: ' . $conn->error]);
    }
}

// READ - Get all orders
elseif ($action === 'get_all') {
    if (!is_logged_in()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }

    if ($_SESSION['user_role'] === 'admin') {
        $sql = "SELECT o.*, u.name as user_name FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC";
    } else {
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
    }

    $result = $conn->query($sql);
    $orders = [];
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    echo json_encode(['success' => true, 'data' => $orders]);
}

// UPDATE STATUS
elseif ($action === 'update_status') {
    if (!is_logged_in() || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }

    $id = clean_input($_POST['id']);
    $status = clean_input($_POST['status']);

    $sql = "UPDATE orders SET status = '$status' WHERE id = $id";

    echo $conn->query($sql) 
        ? json_encode(['success' => true, 'message' => 'Status berhasil diupdate!'])
        : json_encode(['success' => false, 'message' => 'Gagal mengupdate status: ' . $conn->error]);
}

// DELETE
elseif ($action === 'delete') {
    if (!is_logged_in() || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }

    $id = clean_input($_POST['id']);
    $sql = "DELETE FROM orders WHERE id = $id";

    echo $conn->query($sql) 
        ? json_encode(['success' => true, 'message' => 'Order berhasil dihapus!'])
        : json_encode(['success' => false, 'message' => 'Gagal menghapus order: ' . $conn->error]);
}

// GET STATS
elseif ($action === 'get_stats') {
    if (!is_logged_in() || $_SESSION['user_role'] !== 'admin') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }

    $total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
    $total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
    $total_revenue = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status='Selesai'")->fetch_assoc()['total'];
    $pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='Menunggu Konfirmasi'")->fetch_assoc()['count'];

    echo json_encode([
        'success' => true,
        'data' => [
            'total_orders' => $total_orders,
            'total_users' => $total_users,
            'total_revenue' => $total_revenue ? $total_revenue : 0,
            'pending_orders' => $pending_orders
        ]
    ]);
}

$conn->close();
?>
