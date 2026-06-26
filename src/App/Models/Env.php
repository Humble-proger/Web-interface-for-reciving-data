<?php

namespace App\Models;

/**
 * Configuration class for the server
 */
class Env
{
    private static array $variables = [];
    private static bool $loaded = false;
    
    /**
     * Load the .env file
     * @param ?string $path Path to the configuration file
     * @return void
     */
    public static function load(?string $path = null): void
    {
        if (self::$loaded) {
            return;
        }
        
        $path = $path ?? __DIR__ . '/../../.env';
        
        if (!file_exists($path)) {
            self::$loaded = true;
            return;
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // NOTE: Skip comments
            if (str_starts_with(trim($line), '#')) {
                continue;
            }
            
            // NOTE: Parse the variable
            $parts = explode('=', $line, 2);
            if (\count($parts) !== 2) {
                continue;
            }
            
            $key = trim($parts[0]);
            $value = trim($parts[1]);
            
            // NOTE: Delete quotes if present
            $value = self::sanitizeValue($value);
            
            self::$variables[$key] = $value;
            
            // NOTE: Set in $_ENV and putenv
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
        
        self::$loaded = true;
    }
    
    /**
     * Get the environment variable
     * @param string $key The key of the environment variable
     * @param mixed $default The value to return if the variable is not found
     */
    public static function get(string $key, $default = null)
    {
        if (!self::$loaded) {
            self::load();
        }
        
        // Priority: getenv > $_ENV > self::$variables > default
        $value = getenv($key);
        if ($value !== false) {
            return self::castValue($value);
        }
        
        if (isset($_ENV[$key])) {
            return self::castValue($_ENV[$key]);
        }
        
        if (isset(self::$variables[$key])) {
            return self::castValue(self::$variables[$key]);
        }
        
        return $default;
    }
    
    /**
     * Get all environment variables
     * @return array Array with all environment variables
     */
    public static function all(): array
    {
        if (!self::$loaded) {
            self::load();
        }
        
        return self::$variables;
    }
    
    /**
     * Check if an environment variable is set
     * @param string $key The key of the environment variable
     * @return bool True if the variable is set, false otherwise
     */
    public static function has(string $key): bool
    {
        return self::get($key) !== null;
    }
    
    private static function sanitizeValue(string $value): string
    {
        $length = strlen($value);
        
        // Delete quotes if present
        if ($length >= 2) {
            if (($value[0] === '"' && $value[$length - 1] === '"') ||
                ($value[0] === "'" && $value[$length - 1] === "'")) {
                $value = substr($value, 1, -1);
            }
        }
        
        // Process escaped characters
        $value = str_replace('\\n', "\n", $value);
        $value = str_replace('\\r', "\r", $value);
        $value = str_replace('\\t', "\t", $value);
        $value = str_replace('\\\\', '\\', $value);
        
        return $value;
    }
    
    private static function castValue(string $value)
    {
        // Boolean values
        if ($value === 'true' || $value === 'TRUE') {
            return true;
        }
        if ($value === 'false' || $value === 'FALSE') {
            return false;
        }
        
        // null
        if ($value === 'null' || $value === 'NULL') {
            return null;
        }
        
        // Numbers
        if (is_numeric($value) && !str_contains($value, ',')) {
            if (str_contains($value, '.')) {
                return (float)$value;
            }
            return (int)$value;
        }
        
        return $value;
    }
}