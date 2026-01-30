<?php
/**
 * Validator Class
 * Input validation and sanitization utilities
 */

class Validator {
    private $errors = [];
    private $data = [];
    
    /**
     * Validate required field
     */
    public function required($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (empty($value) && $value !== '0') {
            $this->errors[$field] = "$fieldName is required";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate email
     */
    public function email($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!Security::validateEmail($value)) {
            $this->errors[$field] = "$fieldName must be a valid email address";
            return false;
        }
        $this->data[$field] = strtolower(trim($value));
        return true;
    }
    
    /**
     * Validate university email
     */
    public function universityEmail($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!Security::validateUniversityEmail($value)) {
            $this->errors[$field] = "$fieldName must be a valid university email address";
            return false;
        }
        $this->data[$field] = strtolower(trim($value));
        return true;
    }
    
    /**
     * Validate minimum length
     */
    public function minLength($field, $value, $min, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (strlen($value) < $min) {
            $this->errors[$field] = "$fieldName must be at least $min characters";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate maximum length
     */
    public function maxLength($field, $value, $max, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (strlen($value) > $max) {
            $this->errors[$field] = "$fieldName must not exceed $max characters";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate numeric value
     */
    public function numeric($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!is_numeric($value)) {
            $this->errors[$field] = "$fieldName must be a number";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate integer value
     */
    public function integer($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!filter_var($value, FILTER_VALIDATE_INT)) {
            $this->errors[$field] = "$fieldName must be an integer";
            return false;
        }
        $this->data[$field] = (int)$value;
        return true;
    }
    
    /**
     * Validate date format
     */
    public function date($field, $value, $format = 'Y-m-d', $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        $d = DateTime::createFromFormat($format, $value);
        if (!$d || $d->format($format) !== $value) {
            $this->errors[$field] = "$fieldName must be a valid date in format $format";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate enum value
     */
    public function enum($field, $value, $allowedValues, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!in_array($value, $allowedValues)) {
            $this->errors[$field] = "$fieldName must be one of: " . implode(', ', $allowedValues);
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate UUID format
     */
    public function uuid($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!Security::validateUUID($value)) {
            $this->errors[$field] = "$fieldName must be a valid UUID";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate phone number
     */
    public function phone($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        $pattern = '/^[\+]?[(]?[0-9]{1,4}[)]?[-\s\.]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,9}$/';
        if (!preg_match($pattern, $value)) {
            $this->errors[$field] = "$fieldName must be a valid phone number";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate password strength
     */
    public function password($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        $result = Security::validatePasswordStrength($value);
        if (!$result['valid']) {
            $this->errors[$field] = $result['message'];
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate match (e.g., password confirmation)
     */
    public function match($field, $value, $matchField, $matchValue, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if ($value !== $matchValue) {
            $this->errors[$field] = "$fieldName does not match";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate URL
     */
    public function url($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            $this->errors[$field] = "$fieldName must be a valid URL";
            return false;
        }
        $this->data[$field] = $value;
        return true;
    }
    
    /**
     * Validate boolean
     */
    public function boolean($field, $value, $fieldName = null) {
        $fieldName = $fieldName ?? $field;
        if (!is_bool($value) && !in_array($value, ['0', '1', 'true', 'false'], true)) {
            $this->errors[$field] = "$fieldName must be a boolean value";
            return false;
        }
        $this->data[$field] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        return true;
    }
    
    /**
     * Check if validation passed
     */
    public function passes() {
        return empty($this->errors);
    }
    
    /**
     * Check if validation failed
     */
    public function fails() {
        return !$this->passes();
    }
    
    /**
     * Get validation errors
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Get validated data
     */
    public function getData() {
        return $this->data;
    }
    
    /**
     * Add custom error
     */
    public function addError($field, $message) {
        $this->errors[$field] = $message;
    }
    
    /**
     * Clear errors
     */
    public function clearErrors() {
        $this->errors = [];
    }
    
    /**
     * Sanitize all input data
     */
    public static function sanitizeInput($data) {
        return Security::sanitize($data);
    }
}
