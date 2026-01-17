<?php
include 'config.php';

$isi_file = '';
$error = '';

// KERENTANAN: Local File Inclusion (LFI)
if (isset($_GET['file'])) {
    $filename = $_GET['file'];
    
    // TIDAK ADA validasi - langsung baca file
    if (file_exists($filename)) {
        $isi_file = htmlspecialchars(file_get_contents($filename));
    } else {
        $error = "File tidak ditemukan!";
    }
}

// Buat file contoh jika belum ada
if (!file_exists('file1.txt')) {
    file_put_contents('file1.txt', "Ini adalah file contoh.\nBerisi data untuk testing.");
}
if (!file_exists('file2.txt')) {
    file_put_contents('file2.txt', "File contoh kedua.\nUntuk demonstrasi kerentanan LFI.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Penampil File Rentan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>📄 PENAMPIL FILE RENTAN</h1>
        
        <div class="file-viewer">
            <h2>Pilih File untuk Dilihat</h2>
            
            <div class="file-list">
                <h3>File yang Diizinkan:</h3>
                <ul>
                    <li><a href="?file=file1.txt">file1.txt</a></li>
                    <li><a href="?file=file2.txt">file2.txt</a></li>
                </ul>
                
                <div class="vuln-info">
                    <h3>🚨 KERENTANAN: LOCAL FILE INCLUSION (LFI)</h3>
                    <p>Coba akses file sistem dengan path traversal:</p>
                    <ul>
                        <li><a href="?file=../../../../windows/win.ini" target="_blank">Windows: win.ini</a></li>
                        <li><a href="?file=../../../xampp/apache/logs/access.log" target="_blank">Apache Access Log</a></li>
                        <li><a href="?file=./config.php" target="_blank">File config.php</a></li>
                    </ul>
                    <p>Atau coba manual: <code>?file=../../../etc/passwd</code> (Linux)</p>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($isi_file): ?>
                <div class="file-content">
                    <h3>Isi File <?php echo htmlspecialchars($_GET['file']); ?>:</h3>
                    <pre><?php echo $isi_file; ?></pre>
                </div>
            <?php endif; ?>
            
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>