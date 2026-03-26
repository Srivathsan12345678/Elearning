<?php
// ============================================================
// Database Configuration
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Default XAMPP password is empty
define('DB_NAME', 'elearning_db');
define('SITE_NAME', 'LearnHub');

// Create MySQLi connection
$conn = new mysqli("127.0.0.1", "root", "", "elearning_db", 4306);

// Check connection
if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;color:#c0392b;">
        <h2>⚠️ Database Connection Failed</h2>
        <p>Error: ' . htmlspecialchars($conn->connect_error) . '</p>
        <p>Please ensure XAMPP is running and the database <strong>elearning_db</strong> exists.</p>
    </div>');
}

// Set charset
$conn->set_charset('utf8mb4');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: Is user logged in?
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Helper: Redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper: Sanitize input
function sanitize($conn, $data) {
    return $conn->real_escape_string(trim(htmlspecialchars($data)));
}
