<?php

namespace App\Cache;

use App\Cache\FileCache;

final class CacheContainer
{
    private static ?FileCache $_cache = null;
    
    /**
     * Get instance of FileCache object (Singleton)
     * @return FileCache|null
     */
    public static function getCache(): FileCache
    {
        if (self::$_cache === null) {
            self::$_cache = new FileCache();
        }
        return self::$_cache;
    }

    private function __clone() {}

    private function __wakeup() {}
}