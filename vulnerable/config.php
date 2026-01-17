<?php
// KONFIGURASI VERSI RENTAN - TANPA KEAMANAN
session_start();

// Matikan error reporting untuk sembunyikan error (praktik buruk!)
error_reporting(0);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "vulnerable_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi database gagal");
}
?>