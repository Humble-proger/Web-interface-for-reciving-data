<?php

namespace App\Models;

use App\Models\FileCache;

class CacheRepository
{
    private static ?FileCache $_cache = null;
    
    /**
     * Get data from the cache. 
     * If the cache is not saved, the method calls the callback function and save the result
     */
    public static function remember(string $key, callable $callback, int $ttl = 60)
    {
        $cached = self::getCache()->get($key);
        if ($cached !== null) {
            return $cached;
        }
        
        $data = $callback();
        self::getCache()->set($key, $data, $ttl);
        return $data;
    }
    
    /**
     * Invalidate cache by key
     */
    public static function forget(string $key): void
    {
        self::getCache()->delete($key);
    }
    
    /**
     * Invalidate cache by prefix
     */
    public static function forgetPrefix(string $prefix): void
    {
        self::getCache()->deleteByPrefix($prefix);
    }

    public static function getCache(): FileCache
    {
        if (self::$_cache === null) {
            self::$_cache = new FileCache();
        }
        return self::$_cache;
    }
}