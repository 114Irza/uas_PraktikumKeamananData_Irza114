<?php
include 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi CSRF token
    if (!CSRF_Protection::validate_token($_POST['csrf_token'] ?? '')) {
        $message = "Token keamanan tidak valid. Silakan refresh halaman.";
    } else {
        $comment = trim($_POST['comment'] ?? '');
        $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 1;
        
        // Validasi input
        if (empty($comment)) {
            $message = "Komentar tidak boleh kosong.";
        } elseif (strlen($comment) > 1000) {
            $message = "Komentar terlalu panjang (maks 1000 karakter).";
        } else {
            // Sanitasi komentar (hanya izinkan HTML aman)
            $allowed_tags = '<b><i><u><strong><em><code><pre>';
            $sanitized_comment = strip_tags($comment, $allowed_tags);
            
            // Proteksi XSS tambahan
            $sanitized_comment = htmlspecialchars($sanitized_comment, ENT_QUOTES, 'UTF-8');
            
            // Gunakan prepared statement
            $stmt = $conn->prepare("INSERT INTO comments (user_id, comment, sanitized_comment) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $comment, $sanitized_comment);
            
            if ($stmt->execute()) {
                $message = "Komentar berhasil diposting!";
            } else {
                $message = "Error posting komentar.";
            }
        }
    }
}

// Ambil semua komentar (versi sanitized)
$sql = "SELECT c.*, u.username FROM comments c LEFT JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Sistem Komentar Aman</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>💬 SISTEM KOMENTAR AMAN</h1>
        
        <div class="comment-form">
            <h2>Posting Komentar</h2>
            
            <?php if ($message): ?>
                <div class="alert info"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <?php echo CSRF_Protection::get_token_field(); ?>
                
                <div class="form-group">
                    <label>Komentar Anda (maks 1000 karakter):</label>
                    <textarea name="comment" rows="4" placeholder="Tulis komentar..." 
                              maxlength="1000" required></textarea>
                    <div class="char-count">Karakter: <span id="charCount">0</span>/1000</div>
                </div>
                
                <button type="submit">Posting Komentar</button>
            </form>
            
            <div class="security-info">
                <h3>✅ FITUR KEAMANAN:</h3>
                <ul>
                    <li><strong>CSRF Protection:</strong> Validasi token di semua form</li>
                    <li><strong>Validasi Input:</strong> Cek panjang dan konten</li>
                    <li><strong>Output Encoding:</strong> htmlspecialchars() digunakan</li>
                    <li><strong>XSS Prevention:</strong> Strip tag tidak aman, encode output</li>
                    <li><strong>SQL Injection Prevention:</strong> Prepared statements</li>
                    <li><strong>Content Security:</strong> Hanya tag HTML aman yang diizinkan</li>
                </ul>
                
                <p><strong>Tag HTML yang Diizinkan:</strong> &lt;b&gt;, &lt;i&gt;, &lt;u&gt;, &lt;strong&gt;, &lt;em&gt;, &lt;code&gt;, &lt;pre&gt;</p>
                
                <h4>Coba XSS (akan di-block):</h4>
                <code>&lt;script&gt;alert("XSS")&lt;/script&gt;</code><br>
                <code>&lt;img src=x onerror=alert(1)&gt;</code>
            </div>
            
            <hr>
            
            <h2>Komentar Terbaru (Sudah Disanitasi)</h2>
            <div class="comments-list">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="comment">
                        <strong><?php echo htmlspecialchars($row['username']); ?>:</strong>
                        <div class="comment-text">
                            <!-- AMAN: Gunakan versi sanitized -->
                            <?php echo $row['sanitized_comment']; ?>
                        </div>
                        <small><?php echo htmlspecialchars($row['created_at']); ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>
    
    <script>
        // Counter karakter
        document.querySelector('textarea[name="comment"]').addEventListener('input', function() {
            document.getElementById('charCount').textContent = this.value.length;
        });
    </script>
</body>
</html>