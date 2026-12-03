<?php

namespace App\Support;

use Carbon\Carbon;

class SchedulerMonitor
{
    public const LOCK_FILENAME = 'schedule_work.lock';
    public const META_FILENAME = 'schedule_work_meta.json';

    /**
     * Handle file lock yang dipertahankan selama proses schedule:work berjalan.
     *
     * @var resource|null
     */
    private static $lockHandle = null;

    public static function lockPath(): string
    {
        return storage_path('app/' . self::LOCK_FILENAME);
    }

    public static function metaPath(): string
    {
        return storage_path('app/' . self::META_FILENAME);
    }

    /**
     * Mengambil lock eksklusif untuk proses `php artisan schedule:work`.
     */
    public static function acquireWorkerLock(): bool
    {
        if (is_resource(self::$lockHandle)) {
            return true;
        }

        $lockPath = self::lockPath();
        $dir = dirname($lockPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $handle = @fopen($lockPath, 'c+');
        if ($handle === false) {
            return false;
        }

        if (!@flock($handle, LOCK_EX | LOCK_NB)) {
            @fclose($handle);
            return false;
        }

        self::$lockHandle = $handle;

        $now = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');
        self::writeMeta([
            'pid' => getmypid(),
            'mode' => 'php artisan schedule:work',
            'timezone' => 'Asia/Jakarta',
            'started_at' => $now,
            'last_tick_at' => null,
        ]);

        return true;
    }

    /**
     * Melepaskan lock saat proses `php artisan schedule:work` berhenti.
     */
    public static function releaseWorkerLock(): void
    {
        if (is_resource(self::$lockHandle)) {
            @flock(self::$lockHandle, LOCK_UN);
            @fclose(self::$lockHandle);
        }

        self::$lockHandle = null;
    }

    /**
     * Mencatat waktu pemeriksaan jadwal terakhir ketika `schedule:work` sedang aktif.
     */
    public static function recordWorkerTick(): void
    {
        if (!self::isScheduleWorkerRunning()) {
            return;
        }

        $meta = self::getWorkerMeta();
        $meta['mode'] = 'php artisan schedule:work';
        $meta['timezone'] = 'Asia/Jakarta';
        $meta['last_tick_at'] = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');

        self::writeMeta($meta);
    }

    /**
     * Memeriksa apakah proses `php artisan schedule:work` benar-benar sedang berjalan.
     */
    public static function isScheduleWorkerRunning(): bool
    {
        if (is_resource(self::$lockHandle)) {
            return true;
        }

        $lockPath = self::lockPath();
        if (!file_exists($lockPath)) {
            return false;
        }

        $handle = @fopen($lockPath, 'r');
        if ($handle === false) {
            return false;
        }

        // Jika shared lock berhasil didapat, berarti tidak ada proses schedule:work yang memegang LOCK_EX.
        $acquired = @flock($handle, LOCK_SH | LOCK_NB);
        if ($acquired) {
            @flock($handle, LOCK_UN);
            @fclose($handle);
            return false;
        }

        @fclose($handle);
        return true;
    }

    /**
     * Mengambil metadata runtime dari proses `schedule:work`.
     */
    public static function getWorkerMeta(): array
    {
        $metaPath = self::metaPath();
        if (!file_exists($metaPath)) {
            return [];
        }

        $decoded = json_decode((string) @file_get_contents($metaPath), true);
        return is_array($decoded) ? $decoded : [];
    }

    private static function writeMeta(array $payload): void
    {
        $metaPath = self::metaPath();
        $dir = dirname($metaPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        @file_put_contents($metaPath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
