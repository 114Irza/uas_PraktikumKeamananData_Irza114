<?php
include 'config.php';

$konten = '';
$error = '';
$ip = $_SERVER['REMOTE_ADDR'];

// Rate limiting untuk pengambilan URL
$rateLimiter = new RateLimiter($conn);
if (!$rateLimiter->check_rate_limit($ip, 'url_fetch')) {
    $error = "Terlalu banyak request pengambilan URL. Tunggu 1 menit.";
}

// AMAN: Pengambilan URL dengan restriksi
if (isset($_GET['url']) && !$error) {
    $url = filter_var($_GET['url'], FILTER_SANITIZE_URL);
    
    // Parse URL
    $parsed_url = parse_url($url);
    
    // Validasi URL
    if (!$parsed_url || !isset($parsed_url['host'])) {
        $error = "Format URL tidak valid.";
    } else {
        $host = $parsed_url['host'];
        
        // Cek keamanan
        $blocked_ips = [
            '127.0.0.1', 'localhost', '0.0.0.0',
            '169.254.169.254', // AWS metadata
            '10.', '172.16.', '172.31.', '192.168.' // IP private ranges
        ];
        
        $blocked_schemes = ['file', 'gopher', 'ftp'];
        $scheme = $parsed_url['scheme'] ?? 'http';
        
        // Cek untuk skema yang diblokir
        if (in_array(strtolower($scheme), $blocked_schemes)) {
            $error = "Skema URL tidak diizinkan.";
        }
        // Cek untuk akses private/localhost
        elseif (in_array($host, $blocked_ips) || 
                preg_match('/^(10\.|172\.(1[6-9]|2[0-9]|3[0-1])\.|192\.168\.)/', $host)) {
            $error = "Akses ke sumber daya internal tidak diizinkan.";
        }
        // Cek DNS resolution untuk SSRF
        else {
            $resolved_ip = gethostbyname($host);
            foreach ($blocked_ips as $blocked) {
                if (strpos($resolved_ip, $blocked) === 0) {
                    $error = "Akses ke sumber daya internal tidak diizinkan.";
                    break;
                }
            }
        }
        
        // Jika semua cek lolos, ambil URL dengan setting aman
        if (!$error) {
            // Gunakan cURL dengan opsi aman
            $ch = curl_init();
            
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false, // Jangan ikuti redirect
                CURLOPT_MAXREDIRS => 0,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_USERAGENT => 'SecureURLFetcher/1.0',
                CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HTTPHEADER => [
                    'Accept: text/html,application/xhtml+xml',
                    'Accept-Language: en-US,en;q=0.9',
                ]
            ]);
            
            $konten = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            
            if (curl_errno($ch)) {
                $error = "Error mengambil URL: " . curl_error($ch);
            } elseif ($http_code != 200) {
                $error = "HTTP Error: " . $http_code;
            } else {
                // Batasi ukuran konten
                if (strlen($konten) > 100000) { // Limit 100KB
                    $konten = substr($konten, 0, 100000) . "\n\n[Konten dipotong karena ukuran terlalu besar]";
                }
                
                // Log pengambilan sukses
                $stmt = $conn->prepare("
                    INSERT INTO security_logs (user_id, action, ip_address, user_agent, severity)
                    VALUES (?, ?, ?, ?, 'low')
                ");
                $user_id = $_SESSION['user_id'] ?? null;
                $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Tidak Diketahui';
                $action = "Mengambil URL: " . substr($url, 0, 100);
                $stmt->bind_param("isss", $user_id, $action, $ip, $user_agent);
                $stmt->execute();
            }
            
            curl_close($ch);
        }
    }
}

// Sanitasi konten untuk ditampilkan
if ($konten) {
    $konten = htmlspecialchars($konten, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengambil URL Aman</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>🌐 PENGAMBIL URL AMAN</h1>
        
        <div class="url-fetcher">
            <h2>Ambil Konten dari URL (Secara Aman)</h2>
            
            <form method="GET">
                <div class="form-group">
                    <label>URL yang akan diambil (HTTP/HTTPS saja):</label>
                    <input type="text" name="url" placeholder="https://example.com" 
                           pattern="https?://.+"
                           title="Harus diawali dengan http:// atau https://"
                           style="width: 80%"
                           value="<?php echo isset($_GET['url']) ? htmlspecialchars($_GET['url']) : ''; ?>">
                </div>
                
                <button type="submit">Ambil URL</button>
            </form>
            
            <div class="security-info">
                <h3>✅ FITUR KEAMANAN:</h3>
                <ul>
                    <li><strong>SSRF Protection:</strong> Blokir IP private dan localhost</li>
                    <li><strong>Rate Limiting:</strong> Maks 5 request per menit</li>
                    <li><strong>Validasi URL:</strong> Hanya HTTP/HTTPS yang diizinkan</li>
                    <li><strong>Sanitasi Input:</strong> filter_var() dan regex</li>
                    <li><strong>Opsi cURL Aman:</strong> No redirects, timeout limits</li>
                    <li><strong>Batas Ukuran Konten:</strong> Maks 100KB per fetch</li>
                    <li><strong>Output Encoding:</strong> htmlspecialchars() pada konten</li>
                </ul>
                
                <h4>Sumber yang Diblokir:</h4>
                <ul>
                    <li>Localhost/127.0.0.1</li>
                    <li>IP private ranges (10.x.x.x, 192.168.x.x)</li>
                    <li>AWS metadata (169.254.169.254)</li>
                    <li>File://, ftp://, gopher:// schemes</li>
                    <li>Sumber daya jaringan internal</li>
                </ul>
                
                <p><strong>URL untuk Testing:</strong></p>
                <ul>
                    <li><a href="?url=https://httpbin.org/get">https://httpbin.org/get</a></li>
                    <li><a href="?url=https://example.com">https://example.com</a></li>
                </ul>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($konten): ?>
                <div class="url-content">
                    <h3>Konten dari <?php echo htmlspecialchars($url); ?>:</h3>
                    <pre><?php echo $konten; ?></pre>
                </div>
            <?php endif; ?>
            
            <p><a href="index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>
</body>
</html>