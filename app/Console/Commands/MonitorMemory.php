<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MonitorMemory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:monitor-memory';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitor application memory usage and log warnings if threshold exceeded';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $memoryUsage = memory_get_usage(true);
        $memoryLimit = $this->getMemoryLimitInBytes();
        $usagePercent = ($memoryUsage / $memoryLimit) * 100;

        $this->info("Memory Usage: " . $this->formatBytes($memoryUsage) . " / " . $this->formatBytes($memoryLimit) . " ({$usagePercent}%)");

        // Warn if usage exceeds 75% of limit
        if ($usagePercent > 75) {
            \Log::warning('High memory usage detected', [
                'usage' => $memoryUsage,
                'limit' => $memoryLimit,
                'percent' => $usagePercent,
            ]);
            $this->warn("[WARNING] Memory usage is at {$usagePercent}% - consider investigating!");
        } else {
            $this->info("[OK] Memory usage is healthy");
        }

        return self::SUCCESS;
    }

    /**
     * Convert memory limit from PHP format to bytes.
     */
    private function getMemoryLimitInBytes(): int
    {
        $limit = ini_get('memory_limit');

        if ($limit === '-1') {
            return PHP_INT_MAX;
        }

        $limit = trim($limit);
        $last = strtolower($limit[strlen($limit) - 1]);

        $limit = (int)$limit;

        return match ($last) {
            'g' => $limit * 1024 * 1024 * 1024,
            'm' => $limit * 1024 * 1024,
            'k' => $limit * 1024,
            default => $limit,
        };
    }

    /**
     * Format bytes to human-readable format.
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
