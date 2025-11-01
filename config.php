<?php
// config.php
session_start();

// DB - sesuaikan jika perlu
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'absensi_db');

function get_db() {
    static $mysqli = null;
    if ($mysqli === null) {
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($mysqli->connect_errno) {
            http_response_code(500);
            echo "DB connection failed: " . $mysqli->connect_error;
            exit;
        }
        $mysqli->set_charset('utf8mb4');
    }
    return $mysqli;
}

// Basic timezone
date_default_timezone_set('Asia/Jakarta');

// Simple base URL helper (adjust if installed to subfolder)
function base_url($path = '') {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    if ($base === '') $base = '/';
    return $base . ($path ? '/' . ltrim($path, '/') : '');
}
