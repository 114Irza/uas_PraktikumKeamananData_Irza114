<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Aplikasi Aman - Beranda</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>🔒 APLIKASI VERSI AMAN</h1>
        <div class="security-box">
            <strong>KEAMANAN AKTIF:</strong> Aplikasi ini sudah dilindungi dengan teknik keamanan modern.
        </div>
        
        <div class="menu">
            <h2>Modul yang Tersedia:</h2>
            <ul>
                <li><a href="login.php">🔑 Login (Dilindungi)</a></li>
                <li><a href="comment.php">💬 Komentar (Aman)</a></li>
                <li><a href="file_viewer.php">📄 Penampil File (Aman)</a></li>
                <li><a href="fetch_url.php">🌐 Pengambil URL (Aman)</a></li>
            </ul>
            
            <div class="info-box">
                <h3>Teknik Keamanan yang Diterapkan:</h3>
                <ol>
                    <li><strong>Password Hashing:</strong> bcrypt dengan salt</li>
                    <li><strong>Rate Limiting:</strong> Maksimal 5 percobaan per menit</li>
                    <li><strong>CSRF Protection:</strong> Token pada semua form</li>
                    <li><strong>Validasi Input:</strong> Whitelist approach</li>
                    <li><strong>Output Encoding:</strong> Pencegahan XSS</li>
                    <li><strong>Prepared Statements:</strong> Pencegahan SQL Injection</li>
                </ol>
            </div>
            
            <p><a href="../index.php">← Kembali ke Menu Utama</a></p>
        </div>
    </div>
</body>
</html>