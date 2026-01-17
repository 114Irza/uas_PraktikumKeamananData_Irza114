<?php
include 'config.php';

$konten = '';
$error = '';

// KERENTANAN: Server-Side Request Forgery (SSRF)
if (isset($_GET['url'])) {
    $url = $_GET['url'];
    
    // TIDAK ADA validasi URL
    try {
        $konten = @file_get_contents($url);
        if ($konten === FALSE) {
            $error = "Gagal mengambil URL";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengambil URL Rentan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>🌐 PENGAMBIL URL RENTAN</h1>
        
        <div class="url-fetcher">
            <h2>Ambil Konten dari URL</h2>
            
            <form method="GET">
                <div class="form-group">
                    <label>URL yang akan diambil:</label>
                    <input type="text" name="url" placeholder="http://example.com" 
                           value="<?php echo isset($_GET['url']) ? htmlspecialchars($_GET['url']) : ''; ?>" 
                           style="width: 80%">
                </div>
                
                <button type="submit">Ambil URL</button>
            </form>
            
            <div class="vuln-info">
                <h3>🚨 KERENTANAN: SERVER-SIDE REQUEST FORGERY (SSRF)</h3>
                <p>Coba ambil URL berikut:</p>
                <ul>
                    <li><a href="?url=http://example.com">http://example.com</a> (Normal)</li>
                    <li><a href="?url=http://localhost/uas_keamanan_nim_anda/vulnerable/config.php">
                        File config via HTTP
                    </a></li>
                    <li><strong>Simulasi SSRF:</strong> 
                        <a href="?url=http://169.254.169.254/metadata">
                            AWS Metadata Endpoint
                        </a> (Akan error, tapi menunjukkan kerentanan)
                    </li>
                </ul>
                <p><strong>Peringatan:</strong> Hanya test di localhost!</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($konten): ?>
                <div class="url-content">
                    <h3>Konten dari <?php echo htmlspecialchars($url); ?>:</h3>
                    <pre><?php echo htmlspecialchars($konten); ?></pre>
                </div>
            <?php endif; ?>
            
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>