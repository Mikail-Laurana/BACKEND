<?php
// validation.php - Kelas untuk validasi input
class InputValidator {
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public static function validatePhone($phone) {
        return preg_match('/^[0-9+\-\s()]{10,15}$/', $phone);
    }
    
    public static function validateNIP($nip) {
        return preg_match('/^[0-9]{8,20}$/', $nip);
    }
    
    public static function validateNIS($nis) {
        return preg_match('/^[0-9]{6,15}$/', $nis);
    }
    
    public static function sanitizeString($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public static function validatePassword($password) {
        // Minimal 8 karakter, ada huruf besar, kecil, angka
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/', $password);
    }
    
    public static function validateRequired($fields, $data) {
        $errors = [];
        foreach($fields as $field) {
            if(empty($data[$field])) {
                $errors[] = "Field {$field} wajib diisi";
            }
        }
        return $errors;
    }
}
?>