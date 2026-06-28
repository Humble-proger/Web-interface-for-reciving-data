<?php

namespace App\Core;

/**
 * Validate data
 */
final class DataValidator
{
    /**
     * Sanitize string values
     */
    public static function sanitizeString(?string $input, ?int $maxLength = null): ?string
    {
        if ($input === null) {
            return null;
        }
        
        $input = preg_replace('/[\x00-\x1F\x7F]/', '', $input);
        
        $input = strip_tags($input);
        
        $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        if ($maxLength !== null && mb_strlen($input) > $maxLength) {
            $input = mb_substr($input, 0, $maxLength);
        }
        
        return $input;
    }
    
    /**
     * Validate int values
     */
    public static function validateInt(
        ?int $value,
        string $fieldName,
        bool $required = false,
        ?int $min = null, 
        ?int $max = null
        ): ?int
    {
        if ($value === null) {
            if ($required) {
                throw new \InvalidArgumentException("{$fieldName} is required");
            }
            return null;
        }    

        if (!is_numeric($value)) {
            throw new \InvalidArgumentException("{$fieldName} must be a number");
        }
        
        $intValue = (int)$value;
        
        if ($min !== null && $intValue < $min) {
            throw new \InvalidArgumentException("{$fieldName} must be at least {$min}");
        }
        
        if ($max !== null && $intValue > $max) {
            throw new \InvalidArgumentException("{$fieldName} must not exceed {$max}");
        }
        
        return $intValue;
    }

    /**
     * Check string values ​​for compliance with valid values
     */
    public static function validateStringEnum(
        ?string $value,
        string $fieldName,
        bool $required = false,
        ?array $options = null
        ) : ?string {
        if ($options === null || empty($options)) {
            throw new \InvalidArgumentException('the array of options is incorrect');
        }
        
        if ($value === null || $value === '') {
            if ($required) {
                throw new \InvalidArgumentException("{$fieldName} is required");
            }
            return null;
        }

        $value = trim($value);
        if (!in_array($value, $options)) {
            throw new \InvalidArgumentException("{$fieldName} has an unknown value");
        }
        
        return $value;
    }
}