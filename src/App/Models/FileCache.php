<?php

namespace App\Models;

/**
 * Save Data to cache
 */
class FileCache
{
    private string $cacheDir;
    private int $defaultTtl;
    private string $cleanupFlagFile;
    private int $cleanupInterval;

    public function __construct(
        ?string $cacheDir = null,
        int $defaultTtl = 60,
        int $timeCleanupInterval = 3600
    ) {
        $this->cacheDir = $cacheDir ?? __DIR__ . '/../../cache/responses';
        $this->defaultTtl = $defaultTtl;
        $this->cleanupInterval = $timeCleanupInterval;
        $this->cleanupFlagFile = $this->cacheDir . '/.last_cleanup';

        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    /**
     * Get the value by key
     * @param string $key Key
     */
    public function get(string $key)
    {
        $this->maybeCleanup();

        $file = $this->getFilePath($key);

        if (!file_exists($file)) {
            return null;
        }

        $fp = fopen($file, 'rb');

        if (!$fp) {
            return null;
        }

        if (!flock($fp, LOCK_SH)) {
            fclose($fp);
            return null;
        }

        $content = '';
        while (!feof($fp)) {
            $content .= fread($fp, 8192);
        }

        flock($fp, LOCK_UN);
        fclose($fp);

        $cached = unserialize($content);

        if ($cached['expires'] < time()) {
            unlink($file);
            return null;
        }

        return $cached['data'] ?? null;
    }

    /**
     * Set the value for key
     * @param string $key Key
     * @param mixed $data Data
     * @param ?int $ttl Key lifetime
     * @return void
     */
    public function set(string $key, $data, ?int $ttl = null): void
    {
        $file = $this->getFilePath($key);
        $expires = time() + ($ttl ?? $this->defaultTtl);
        $cached = [
            'expires' => $expires,
            'data' => $data
        ];

        $fp = fopen($file, 'wb');
        if (!$fp) {
            return;
        }

        if (!flock($fp, LOCK_EX)) {
            fclose($fp);
            return;
        }

        ftruncate($fp, 0);
        fwrite($fp, serialize($cached));
        fflush($fp);
        flock($fp, LOCK_UN);
        fclose($fp);
    }

    /**
     * Delete data by key
     * @param string $key Key
     * @return void
     */
    public function delete(string $key): void
    {
        $file = $this->getFilePath($key);
        if (file_exists($file)) {
            unlink($file);
        }
    }

    /**
     * Clear all cache
     * @return void
     */
    public function clear(): void
    {
        $files = glob($this->cacheDir . '/*.cache');
        foreach ($files as $file) {
            unlink($file);
        }
    }

    /**
     * Delete by prefix
     * @param string $prefix Prefix
     * @return void
     */
    public function deleteByPrefix(string $prefix): void
    {
        $files = glob($this->cacheDir . '/' . md5($prefix) . '_*.cache');
        foreach ($files as $file) {
            unlink($file);
        }
    }

    /**
     * Get the path to file by key
     * @param string $key Key
     * @return string Path to file
     */
    private function getFilePath(string $key): string
    {
        return $this->cacheDir . '/' . md5($key) . '.cache';
    }

    private function maybeCleanup(): void
    {
        if (file_exists($this->cleanupFlagFile)) {
            $lastCleanup = (int) file_get_contents($this->cleanupFlagFile);
            if (time() - $lastCleanup < $this->cleanupInterval) {
                return;
            }
        }

        $this->cleanupExpired();

        file_put_contents($this->cleanupFlagFile, time(), LOCK_EX);
    }

    private function cleanupExpired(): void
    {
        $now = time();
        $files = glob($this->cacheDir . '/*.cache');
        $deleted = 0;

        foreach ($files as $file) {
            if (basename($file) === '.last_cleanup') {
                continue;
            }

            $fp = @fopen($file, 'rb');
            if (!$fp) {
                continue;
            }

            if (!flock($fp, LOCK_SH)) {
                fclose($fp);
                continue;
            }

            $header = fread($fp, 100);
            flock($fp, LOCK_UN);
            fclose($fp);

            if ($header === false) {
                continue;
            }

            if (preg_match('/expires";i:(\d+)/', $header, $matches)) {
                $expires = (int) $matches[1];
                if ($expires < $now) {
                    unlink($file);
                    $deleted++;
                }
            } else {
                // NOTE: Не удалось прочитать expires — удаляем как повреждённый
                unlink($file);
                $deleted++;
            }
        }
    }
}