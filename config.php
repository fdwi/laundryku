    <?php
    // config.php - Konfigurasi Database
    session_start();

    // Konfigurasi Database
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'laundry_db');

    // Koneksi Database
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Set charset UTF-8
    $conn->set_charset("utf8mb4");

    // Fungsi untuk membersihkan input
    function clean_input($data) {
        global $conn;
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $conn->real_escape_string($data);
    }

    // Fungsi untuk cek login
    function is_logged_in() {
        return isset($_SESSION['user_id']);
    }

    // Fungsi untuk redirect
    function redirect($url) {
        header("Location: $url");
        exit();
    }
    ?>