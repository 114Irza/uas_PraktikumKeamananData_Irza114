<?php
include 'config.php';

$pesan_error = '';
$pesan_sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // KERENTANAN: SQL Injection mungkin terjadi
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $pesan_sukses = "Login berhasil! Selamat datang " . htmlspecialchars($user['username']);
    } else {
        $pesan_error = "Username atau password salah!";
        
        // Tidak ada rate limiting - bisa dicoba berkali-kali
        $ip = $_SERVER['REMOTE_ADDR'];
        $log_sql = "INSERT INTO logs (action, ip_address) VALUES ('Login gagal untuk $username', '$ip')";
        $conn->query($log_sql);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Rentan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>🔑 SISTEM LOGIN RENTAN</h1>
        
        <div class="login-form">
            <h2>Form Login</h2>
            
            <?php if ($pesan_error): ?>
                <div class="alert error"><?php echo $pesan_error; ?></div>
            <?php endif; ?>
            
            <?php if ($pesan_sukses): ?>
                <div class="alert success"><?php echo $pesan_sukses; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
                
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                
                <button type="submit">Login</button>
            </form>
            
            <div class="vuln-info">
                <h3>🚨 KERENTANAN: BRUTE FORCE ATTACK</h3>
                <p>Sistem ini rentan terhadap serangan brute force karena:</p>
                <ul>
                    <li>Tidak ada <strong>rate limiting</strong></li>
                    <li>Password disimpan <strong>plaintext</strong> di database</li>
                    <li>Tidak ada <strong>lockout account</strong> setelah percobaan gagal</li>
                    <li>Rentan <strong>SQL Injection</strong></li>
                </ul>
                
                <h4>Akun untuk Testing:</h4>
                <ul>
                    <li><strong>Username:</strong> admin | <strong>Password:</strong> admin123</li>
                    <li><strong>Username:</strong> user1 | <strong>Password:</strong> password123</li>
                </ul>
                
                <h4>Coba SQL Injection:</h4>
                <p>Username: <code>' OR '1'='1</code><br>
                Password: <code>apa saja</code></p>
            </div>
            
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>