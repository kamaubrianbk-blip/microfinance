<?php
class Validation {
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    public function validatePassword($password) {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password);
    }
    
    public function validateUsername($username) {
        return preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username);
    }
    
    public function validatePhone($phone) {
        return preg_match('/^\+?[1-9]\d{1,14}$/', $phone);
    }
    
    public function validateOTP($otp) {
        return preg_match('/^\d{6}$/', $otp);
    }
    
    public function sanitizeInput($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public function validateRole($role) {
        return in_array($role, ['admin', 'loan_officer', 'client', 'collection_agent']);
    }
    
    public function validateName($name) {
        return preg_match('/^[a-zA-Z\s\-\'\.]{2,100}$/', $name);
    }
    
    public function validateAmount($amount) {
        return is_numeric($amount) && $amount > 0;
    }
    
    public function validateLoanTerm($term) {
        return is_numeric($term) && $term >= 1 && $term <= 120;
    }
}
?>