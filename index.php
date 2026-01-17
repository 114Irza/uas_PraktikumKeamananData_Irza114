<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>UAS Keamanan Data & Informasi - Praktikum</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
        }
        
        h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #666;
            font-size: 18px;
        }
        
        .student-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
        }
        
        .student-info p {
            margin: 8px 0;
            color: #555;
            font-size: 16px;
        }
        
        .version-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin: 40px 0;
        }
        
        .version-card {
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .version-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .vulnerable-card {
            border: 3px solid #ff4444;
            background: #fff5f5;
        }
        
        .secure-card {
            border: 3px solid #00cc44;
            background: #f5fff5;
        }
        
        .version-title {
            font-size: 24px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .vulnerable-card .version-title {
            color: #ff4444;
        }
        
        .secure-card .version-title {
            color: #00cc44;
        }
        
        .version-desc {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .btn {
            display: inline-block;
            padding: 14px 35px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 18px;
            margin-top: 15px;
            transition: all 0.3s;
        }
        
        .btn-vulnerable {
            background: #ff4444;
        }
        
        .btn-vulnerable:hover {
            background: #cc0000;
            transform: scale(1.05);
        }
        
        .btn-secure {
            background: #00cc44;
        }
        
        .btn-secure:hover {
            background: #009933;
            transform: scale(1.05);
        }
        
        .instructions {
            background: #f0f7ff;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 5px solid #667eea;
        }
        
        .instructions h3 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .instructions ol {
            margin-left: 25px;
            color: #555;
        }
        
        .instructions li {
            margin: 10px 0;
            line-height: 1.5;
        }
        
        @media (max-width: 768px) {
            .version-selector {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 20px;
            }
            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>UAS Praktikum Keamanan Data </h1>
            <p class="subtitle">Praktikum - Simulasi Keamanan Web</p>
        </div>
        
        <div class="student-info">
            <p><strong>Nama:</strong> [Muh Irza Febriansyah]</p>
            <p><strong>NIM:</strong> [C2C023114]</p>
            <p><strong>Kelas:</strong> D</p>
            <p><strong>Mata Kuliah:</strong> Keamanan Data (Praktikum)</p>
            <p><strong>Dosen Penguji:</strong> Dr. Dhendra Marutho, S.Kom., M.Kom</p>
        </div>
        
        <div class="version-selector">
            <!-- VERSI RENTAN -->
            <div class="version-card vulnerable-card">
                <h2 class="version-title">🔓 VERSI TIDAK AMAN</h2>
                <p class="version-desc">
                    Aplikasi dengan celah keamanan untuk tujuan pembelajaran.
                    Mengandung kerentanan yang sengaja dibuat.
                </p>
                <div style="text-align: left; margin: 20px 0; padding-left: 20px;">
                    <h4 style="color: #ff4444;">Kerentanan:</h4>
                    <ul style="color: #ff4444;">
                        <li>Brute Force Attack</li>
                        <li>Cross-Site Scripting (XSS)</li>
                        <li>Local File Inclusion (LFI)</li>
                        <li>Server-Side Request Forgery (SSRF)</li>
                    </ul>
                </div>
                <a href="vulnerable/index.php" class="btn btn-vulnerable">MASUK KE VERSI RENTAN</a>
            </div>
            
            <!-- VERSI AMAN -->
            <div class="version-card secure-card">
                <h2 class="version-title">🔒 VERSI AMAN</h2>
                <p class="version-desc">
                    Aplikasi yang sama dengan perlindungan keamanan.
                    Sudah diperbaiki dengan teknik mitigasi.
                </p>
                <div style="text-align: left; margin: 20px 0; padding-left: 20px;">
                    <h4 style="color: #00cc44;">Proteksi:</h4>
                    <ul style="color: #00cc44;">
                        <li>Rate Limiting & Account Lockout</li>
                        <li>Validasi Input & Sanitasi</li>
                        <li>CSRF Token Protection</li>
                        <li>Password Hashing (bcrypt)</li>
                    </ul>
                </div>
                <a href="secure/index.php" class="btn btn-secure">MASUK KE VERSI AMAN</a>
            </div>
        </div>
        
        <div class="instructions">
            <h3>📋 PETUNJUK PENGGUNAAN:</h3>
            <ol>
                <li>Import file <code>database.sql</code> dari folder <code>vulnerable/</code> dan <code>secure/</code></li>
                <li>Pastikan Apache dan MySQL berjalan di XAMPP/WAMP</li>
                <li>Uji versi rentan untuk melihat kerentanan keamanan</li>
                <li>Uji versi aman untuk melihat cara mitigasi</li>
                <li>Hanya gunakan untuk pembelajaran di localhost</li>
                <li>Jangan gunakan untuk menyerang sistem nyata</li>
            </ol>
        </div>
    </div>
</body>
</html>