<?php
// auth_middleware.php - Middleware untuk autentikasi
class AuthMiddleware {
    
    public static function requireLogin() {
        session_start();
        if(!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized - Login required']);
            exit;
        }
    }
    
    public static function requireRole($required_roles) {
        self::requireLogin();
        
        if(!in_array($_SESSION['role'], $required_roles)) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden - Insufficient permissions']);
            exit;
        }
    }
    
    public static function rateLimiting($max_attempts = 5, $time_window = 300) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $key = "rate_limit_{$ip}";
        
        if(!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 0, 'first_attempt' => time()];
        }
        
        $data = $_SESSION[$key];
        
        if(time() - $data['first_attempt'] > $time_window) {
            $_SESSION[$key] = ['count' => 1, 'first_attempt' => time()];
        } else {
            $_SESSION[$key]['count']++;
            
            if($_SESSION[$key]['count'] > $max_attempts) {
                http_response_code(429);
                echo json_encode(['error' => 'Too many requests']);
                exit;
            }
        }
    }
}
?>