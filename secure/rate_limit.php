<?php
// SISTEM RATE LIMITING
class RateLimiter {
    private $conn;
    private $max_attempts = 5;
    private $time_window = 60; // 1 menit dalam detik
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    public function check_rate_limit($ip, $action) {
        $now = time();
        $window_start = $now - $this->time_window;
        
        // Bersihkan record lama
        $this->clean_old_records($window_start);
        
        // Cek percobaan saat ini
        $stmt = $this->conn->prepare("
            SELECT SUM(attempts) as total_attempts 
            FROM rate_limits 
            WHERE ip_address = ? AND action = ? AND last_attempt > FROM_UNIXTIME(?)
        ");
        $stmt->bind_param("ssi", $ip, $action, $window_start);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $total_attempts = $row['total_attempts'] ?? 0;
        
        if ($total_attempts >= $this->max_attempts) {
            $this->log_security_event(null, "Rate limit terlampaui untuk $action", $ip, 'high');
            return false;
        }
        
        // Catat percobaan ini
        $this->record_attempt($ip, $action);
        return true;
    }
    
    private function record_attempt($ip, $action) {
        $stmt = $this->conn->prepare("
            INSERT INTO rate_limits (ip_address, action, attempts, first_attempt, last_attempt)
            VALUES (?, ?, 1, NOW(), NOW())
            ON DUPLICATE KEY UPDATE 
            attempts = attempts + 1,
            last_attempt = NOW()
        ");
        $stmt->bind_param("ss", $ip, $action);
        $stmt->execute();
    }
    
    private function clean_old_records($window_start) {
        $stmt = $this->conn->prepare("
            DELETE FROM rate_limits WHERE last_attempt < FROM_UNIXTIME(?)
        ");
        $stmt->bind_param("i", $window_start);
        $stmt->execute();
    }
    
    private function log_security_event($user_id, $action, $ip, $severity = 'medium') {
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Tidak Diketahui';
        $stmt = $this->conn->prepare("
            INSERT INTO security_logs (user_id, action, ip_address, user_agent, severity)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $user_id, $action, $ip, $user_agent, $severity);
        $stmt->execute();
    }
    
    // Cek apakah akun terkunci
    public function is_account_locked($username) {
        $stmt = $this->conn->prepare("
            SELECT account_locked FROM users WHERE username = ?
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            return $row['account_locked'] == 1;
        }
        return false;
    }
    
    // Tambah percobaan login gagal
    public function increment_failed_attempt($username) {
        $stmt = $this->conn->prepare("
            UPDATE users 
            SET login_attempts = login_attempts + 1, 
                last_attempt = NOW(),
                account_locked = CASE 
                    WHEN login_attempts + 1 >= 5 THEN 1 
                    ELSE account_locked 
                END
            WHERE username = ?
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        // Log event
        $ip = $_SERVER['REMOTE_ADDR'];
        $this->log_security_event(null, "Percobaan login gagal untuk $username", $ip, 'medium');
    }
    
    // Reset percobaan gagal saat login sukses
    public function reset_failed_attempts($username) {
        $stmt = $this->conn->prepare("
            UPDATE users 
            SET login_attempts = 0, 
                account_locked = 0,
                last_attempt = NULL
            WHERE username = ?
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
    }
}
?>