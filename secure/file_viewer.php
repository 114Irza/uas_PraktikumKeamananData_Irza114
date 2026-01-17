<?php
include 'config.php';

$isi_file = '';
$error = '';
$allowed_extensions = ['txt', 'md', 'log'];
$file_directory = 'secure_files/';

// Buat direktori aman jika belum ada
if (!file_exists($file_directory)) {
    mkdir($file_directory, 0755, true);
    
    // Buat file contoh
    file_put_contents($file_directory . 'file1.txt', "Ini adalah file aman.\nBerisi data untuk testing.");
    file_put_contents($file_directory . 'file2.txt', "File aman kedua.\nUntuk demonstrasi proteksi.");
    file_put_contents($file_directory . 'readme.txt', "README\nSelamat datang di penampil file aman.\nHanya file yang diizinkan bisa dilihat.");
}

// Whitelist file yang diizinkan
$allowed_files = [
    'file1.txt' => 'File contoh 1',
    'file2.txt' => 'File contoh 2',
    'readme.txt' => 'File README'
];

// AMAN: Validasi dan sanitasi parameter file
if (isset($_GET['file'])) {
    $requested_file = basename($_GET['file']); // Hapus directory traversal
    
    // Cek apakah file ada di whitelist
    if (array_key_exists($requested_file, $allowed_files)) {
        $file_path = $file_directory . $requested_file;
        
        // Cek keamanan tambahan
        $real_path = realpath($file_path);
        $base_path = realpath($file_directory);
        
        // Cegah directory traversal
        if ($real_path && strpos($real_path, $base_path) === 0 && 
            file_exists($real_path) && is_file($real_path)) {
            
            // Cek ekstensi file
            $extension = strtolower(pathinfo($real_path, PATHINFO_EXTENSION));
            if (in_array($extension, $allowed_extensions)) {
                // Baca file dengan aman
                $isi_file = htmlspecialchars(file_get_contents($real_path));
            } else {
                $error = "Tipe file tidak diizinkan.";
            }
        } else {
            $error = "File tidak ditemukan atau akses ditolak.";
        }
    } else {
        $error = "File tidak ada dalam daftar yang diizinkan.";
    }
}

// Log akses file
if (isset($requested_file) && !$error) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Tidak Diketahui';
    $user_id = $_SESSION['user_id'] ?? null;
    $action = "Mengakses file: $requested_file";
    
    $stmt = $conn->prepare("
        INSERT INTO security_logs (user_id, action, ip_address, user_agent, severity)
        VALUES (?, ?, ?, ?, 'low')
    ");
    $stmt->bind_param("isss", $user_id, $action, $ip, $user_agent);
    $stmt->execute();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Penampil File Aman</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>📄 PENAMPIL FILE AMAN</h1>
        
        <div class="file-viewer">
            <h2>Pilih File untuk Dilihat</h2>
            
            <div class="file-list">
                <h3>File yang Diizinkan:</h3>
                <ul>
                    <?php foreach ($allowed_files as $filename => $description): ?>
                        <li>
                            <a href="?file=<?php echo urlencode($filename); ?>">
                                <?php echo htmlspecialchars($filename); ?>
                            </a>
                            <span class="file-desc"> - <?php echo htmlspecialchars($description); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <div class="security-info">
                    <h3>✅ FITUR KEAMANAN:</h3>
                    <ul>
                        <li><strong>Whitelist Approach:</strong> Hanya file yang diizinkan bisa diakses</li>
                        <li><strong>Path Traversal Prevention:</strong> basename() dan realpath() checks</li>
                        <li><strong>Restriksi Tipe File:</strong> Hanya .txt, .md, .log yang diizinkan</li>
                        <li><strong>Pemisahan Direktori:</strong> File disimpan di direktori terpisah</li>
                        <li><strong>Log Akses:</strong> Semua akses file dicatat</li>
                        <li><strong>Output Encoding:</strong> htmlspecialchars() pada konten file</li>
                    </ul>
                    
                    <h4>Serangan yang Diblokir:</h4>
                    <ul>
                        <li>Directory traversal (../../../etc/passwd)</li>
                        <li>Absolute path attacks (C:\Windows\system.ini)</li>
                        <li>PHP file inclusion (config.php)</li>
                        <li>Null byte attacks (file.txt%00.php)</li>
                    </ul>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($isi_file): ?>
                <div class="file-content">
                    <h3>Isi File <?php echo htmlspecialchars($requested_file); ?>:</h3>
                    <pre><?php echo $isi_file; ?></pre>
                </div>
            <?php endif; ?>
            
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>