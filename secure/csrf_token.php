<?php
// MANAJEMEN CSRF TOKEN
class CSRF_Protection {
    private static $token_name = 'csrf_token';
    private static $token_expiry = 3600; // 1 jam
    
    public static function generate_token() {
        if (empty($_SESSION[self::$token_name])) {
            $_SESSION[self::$token_name] = bin2hex(random_bytes(32));
            $_SESSION[self::$token_name . '_expiry'] = time() + self::$token_expiry;
        }
        
        // Cek expiry
        if (isset($_SESSION[self::$token_name . '_expiry']) && 
            $_SESSION[self::$token_name . '_expiry'] < time()) {
            self::regenerate_token();
        }
        
        return $_SESSION[self::$token_name];
    }
    
    public static function regenerate_token() {
        unset($_SESSION[self::$token_name]);
        unset($_SESSION[self::$token_name . '_expiry']);
        return self::generate_token();
    }
    
    public static function validate_token($token) {
        if (empty($_SESSION[self::$token_name])) {
            return false;
        }
        
        // Cek expiry
        if (isset($_SESSION[self::$token_name . '_expiry']) && 
            $_SESSION[self::$token_name . '_expiry'] < time()) {
            self::regenerate_token();
            return false;
        }
        
        return hash_equals($_SESSION[self::$token_name], $token);
    }
    
    public static function get_token_field() {
        $token = self::generate_token();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
}
?>