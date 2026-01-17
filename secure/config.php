<?php
// KONFIGURASI VERSI AMAN
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "secure_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    error_log("Koneksi database gagal: " . $conn->connect_error);
    die("Terjadi kesalahan sistem. Silakan coba lagi nanti.");
}

$conn->set_charset("utf8mb4");

// Header keamanan
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");

// Include fungsi keamanan
require_once 'rate_limit.php';
require_once 'csrf_token.php';
?>