<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Aplikasi Rentan - Beranda</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>🔓 APLIKASI VERSI TIDAK AMAN</h1>
        <div class="warning-box">
            <strong>PERINGATAN:</strong> Aplikasi ini mengandung celah keamanan untuk tujuan pembelajaran.
            JANGAN gunakan di lingkungan produksi!
        </div>
        
        <div class="menu">
            <h2>Modul yang Tersedia:</h2>
            <ul>
                <li><a href="login.php">🔑 Login (Rentan Brute Force)</a></li>
                <li><a href="comment.php">💬 Komentar (Rentan XSS)</a></li>
                <li><a href="file_viewer.php">📄 Penampil File (Rentan LFI)</a></li>
                <li><a href="fetch_url.php">🌐 Pengambil URL (Rentan SSRF)</a></li>
            </ul>
            
            <div class="info-box">
                <h3>Kerentanan yang Diimplementasikan:</h3>
                <ol>
                    <li><strong>Brute Force:</strong> Tidak ada pembatasan percobaan login</li>
                    <li><strong>XSS:</strong> Komentar ditampilkan tanpa sanitasi</li>
                    <li><strong>LFI:</strong> File bisa diakses tanpa validasi path</li>
                    <li><strong>SSRF:</strong> URL di-fetch tanpa restriksi</li>
                </ol>
            </div>
            
            <p><a href="../index.php">← Kembali ke Menu Utama</a></p>
        </div>
    </div>
</body>
</html>