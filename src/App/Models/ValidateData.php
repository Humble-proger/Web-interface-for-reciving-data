<?php

namespace App\Models;

class ValidateData
{
    /**
     * Sanitize string values
     */
    public static function sanitizeString(?string $input, ?int $maxLength = null): ?string
    {
        if ($input === null) {
            return null;
        }
        
        // Удаляем управляющие символы
        $input = preg_replace('/[\x00-\x1F\x7F]/', '', $input);
        
        // Удаляем HTML теги
        $input = strip_tags($input);
        
        // Конвертируем спецсимволы в HTML-сущности
        $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Ограничиваем длину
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
     * Валидация строковых значений с ограниченными значениями
     * @param mixed $value Значение проверяемого параметра
     * @param string $fieldName Имя проверяемого параметра
     * @param bool $required Является ли параметр обязательным
     * @param ?array $options Возможные значения
     * @throws \InvalidArgumentException Если параметр не подходит условию
     * @return string|null Проверенный параметр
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
    
    /**
     * Validate string values
     */
    public static function validateString(
        ?string $value, 
        string $fieldName,
        bool $required = false,
        ?int $minLength = null,
        ?int $maxLength = null,
        ?string $pattern = null
    ): ?string {
        if ($value === null || $value === '') {
            if ($required) {
                throw new \InvalidArgumentException("{$fieldName} is required");
            }
            return null;
        }
        
        $value = trim($value);
        $length = mb_strlen($value);
        
        if ($minLength !== null && $length < $minLength) {
            throw new \InvalidArgumentException("{$fieldName} too short (min {$minLength} chars)");
        }
        
        if ($maxLength !== null && $length > $maxLength) {
            throw new \InvalidArgumentException("{$fieldName} too long (max {$maxLength} chars)");
        }
        
        if ($pattern !== null && !preg_match($pattern, $value)) {
            throw new \InvalidArgumentException("{$fieldName} has invalid format");
        }
        
        return $value;
    }
    
    /**
     * Валидация nickname (только буквы, цифры,underscore, hyphen)
     */
    public static function validateNickname(?string $nickname, int $minLength = 3, int $maxLength = 100): ?string
    {
        if ($nickname === null || $nickname === '') {
            return null;
        }
        
        $pattern = '/^[a-zA-Z0-9 _-]+$/';
        
        return self::validateString($nickname, 'display_name', true, $minLength, $maxLength, $pattern);
    }
    
    /**
     * Валидация массива
     */
    public static function validateArray($value, string $fieldName, bool $required = false): ?array
    {
        if ($value === null) {
            if ($required) {
                throw new \InvalidArgumentException("{$fieldName} is required");
            }
            return null;
        }
        
        if (!is_array($value)) {
            throw new \InvalidArgumentException("{$fieldName} must be an array");
        }
        
        return $value;
    }
    
    /**
     * Валидация JSON данных
     * 
     * @param mixed $value JSON строка или массив
     * @param string $fieldName Имя поля для ошибки
     * @param bool $required Обязательно ли поле
     * @param int|null $maxSize Максимальный размер в байтах
     * @return array|null Декодированный JSON как массив
     * @throws \InvalidArgumentException
     */
    public static function validateJSON($value, string $fieldName, bool $required = false, ?int $maxSize = null): ?array
    {
        // 1. Проверка на null/пустоту
        if ($value === null || $value === '') {
            if ($required) {
                throw new \InvalidArgumentException("{$fieldName} is required");
            }
            return null;
        }
        
        $jsonString = null;
        
        // 2. Если это уже массив
        if (is_array($value)) {
            return $value;
        }
        
        // 3. Если это строка
        if (is_string($value)) {
            $jsonString = $value;
            
            // Проверка размера (до декодирования)
            if ($maxSize !== null && strlen($jsonString) > $maxSize) {
                throw new \InvalidArgumentException("{$fieldName} size exceeds {$maxSize} bytes");
            }
            
            // Очистка от лишних экранирований
            $cleaned = $jsonString;
            
            // Декодирование
            $decoded = json_decode($cleaned, true);
            
            // Если не удалось, пробуем с оригинальной строкой
            if (json_last_error() !== JSON_ERROR_NONE) {
                $decoded = json_decode($jsonString, true);
            }
            
            // Если всё равно ошибка
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \InvalidArgumentException(
                    "{$fieldName} is not valid JSON: " . json_last_error_msg()
                );
            }
            
            return $decoded;
        }
        
        throw new \InvalidArgumentException("{$fieldName} must be JSON string or array");
    }
    
    /**
     * Безопасное экранирование для LIKE запросов
     */
    public static function escapeLike(string $value): string
    {
        $escapeChars = ['%', '_', '\\'];
        $escaped = str_replace($escapeChars, ['\\%', '\\_', '\\\\'], $value);
        
        return addcslashes($escaped, "\0");
    }
}