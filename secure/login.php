<?php
include 'config.php';

// Inisialisasi rate limiter
$rateLimiter = new RateLimiter($conn);

$error = '';
$success = '';

// Cek rate limit berdasarkan IP
$ip = $_SERVER['REMOTE_ADDR'];
if (!$rateLimiter->check_rate_limit($ip, 'login')) {
    $error = "Terlalu banyak percobaan login. Tunggu 1 menit.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF token
    if (!CSRF_Protection::validate_token($_POST['csrf_token'] ?? '')) {
        $error = "Token keamanan tidak valid. Silakan refresh halaman.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Cek apakah akun terkunci
        if ($rateLimiter->is_account_locked($username)) {
            $error = "Akun terkunci karena terlalu banyak percobaan gagal.";
        } else {
            // Gunakan prepared statement untuk cegah SQL injection
            $stmt = $conn->prepare("SELECT id, username, password_hash, account_locked FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                // Verifikasi password dengan bcrypt
                if (password_verify($password, $user['password_hash'])) {
                    // Reset percobaan gagal saat login sukses
                    $rateLimiter->reset_failed_attempts($username);
                    
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['login_time'] = time();
                    
                    // Regenerate session ID untuk cegah fixation
                    session_regenerate_id(true);
                    
                    $success = "Login berhasil! Selamat datang " . htmlspecialchars($user['username']);
                    
                    // Log login sukses
                    $stmt = $conn->prepare("
                        INSERT INTO security_logs (user_id, action, ip_address, user_agent, severity)
                        VALUES (?, ?, ?, ?, 'low')
                    ");
                    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Tidak Diketahui';
                    $action = "Login sukses";
                    $stmt->bind_param("isss", $user['id'], $action, $ip, $user_agent);
                    $stmt->execute();
                } else {
                    // Tambah percobaan gagal
                    $rateLimiter->increment_failed_attempt($username);
                    $error = "Username atau password salah!";
                }
            } else {
                // User tidak ada, tapi jangan beri tahu
                $error = "Username atau password salah!";
                sleep(1); // Delay untuk slow down brute force
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Aman</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>🔒 SISTEM LOGIN AMAN</h1>
        
        <div class="login-form">
            <h2>Form Login</h2>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <?php echo CSRF_Protection::get_token_field(); ?>
                
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" 
                           pattern="[A-Za-z0-9_]{3,20}" 
                           title="3-20 karakter, hanya huruf, angka dan underscore"
                           placeholder="Masukkan username" required>
                </div>
                
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" 
                           minlength="8" 
                           pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$"
                           title="Minimal 8 karakter, minimal 1 huruf, 1 angka dan 1 karakter spesial"
                           placeholder="Masukkan password" required>
                </div>
                
                <button type="submit">Login</button>
            </form>
            
            <div class="security-info">
                <h3>✅ FITUR KEAMANAN:</h3>
                <ul>
                    <li><strong>Rate Limiting:</strong> Maks 5 percobaan per menit per IP</li>
                    <li><strong>Account Lockout:</strong> 5 percobaan gagal kunci akun</li>
                    <li><strong>Password Hashing:</strong> bcrypt dengan salt</li>
                    <li><strong>SQL Injection Prevention:</strong> Prepared statements</li>
                    <li><strong>CSRF Protection:</strong> Token di semua form</li>
                    <li><strong>Validasi Input:</strong> Regex pattern untuk username/password</li>
                    <li><strong>Session Security:</strong> Regenerated IDs, timeout</li>
                </ul>
                
                <h4>Akun untuk Testing:</h4>
                <p><strong>Username:</strong> admin<br>
                <strong>Password:</strong> SecurePass123!</p>
                
                <div class="password-rules">
                    <h5>Syarat Password:</h5>
                    <ul>
                        <li>Minimal 8 karakter</li>
                        <li>Minimal 1 huruf</li>
                        <li>Minimal 1 angka</li>
                        <li>Minimal 1 karakter spesial (@$!%*#?&)</li>
                    </ul>
                </div>
            </div>
            
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>