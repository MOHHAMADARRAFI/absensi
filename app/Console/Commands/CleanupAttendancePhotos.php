<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CleanupAttendancePhotos extends Command
{
    /**
     * Direktori relatif yang diizinkan untuk foto dokumentasi absensi.
     */
    private const ALLOWED_DIRECTORY = 'absen';

    /**
     * Ekstensi file gambar absensi yang valid.
     */
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Nama dan signature Artisan command.
     *
     * @var string
     */
    protected $signature = 'attendance:cleanup-photos
                            {--days=7 : Masa penyimpanan foto absensi dalam hari (default: 7)}
                            {--dry-run : Simulasi pembersihan tanpa menghapus file fisik}
                            {--disk=public : Disk storage yang digunakan (default: public)}';

    /**
     * Deskripsi Artisan command.
     *
     * @var string
     */
    protected $description = 'Membersihkan file foto Presensi Masuk dan Pulang yang berusia lebih dari 7 hari secara aman tanpa menghapus data absensi di database.';

    /**
     * Jalankan proses pembersihan foto absensi otomatis.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        if ($days <= 0) {
            $days = 7;
        }

        $isDryRun = (bool) $this->option('dry-run');
        $diskName = (string) ($this->option('disk') ?: 'public');
        $now = Carbon::now('Asia/Jakarta');

        // Foto berusia <= $days hari (termasuk tepat $days hari) tetap dipertahankan.
        // Hanya absensi dengan tanggal sebelum ($now - $days hari) yang melebihi retensi.
        $cutoffDate = $now->copy()->subDays($days)->startOfDay();

        $this->info('=================================================================');
        $this->info('  AUTO CLEANUP FOTO ABSENSI — SIAP PKL KECAMATAN CIKAMPEK');
        $this->info('=================================================================');
        $this->line('Waktu Eksekusi   : ' . $now->format('Y-m-d H:i:s') . ' WIB');
        $this->line("Masa Penyimpanan : {$days} hari (hapus data sebelum " . $cutoffDate->format('Y-m-d') . ')');
        $this->line("Storage Disk     : {$diskName}");

        if ($isDryRun) {
            $this->warn('[DRY-RUN] Mode simulasi aktif — tidak ada file atau status yang diubah.');
        }

        $disk = Storage::disk($diskName);
        $processedPaths = [];
        $checkedCount = 0;
        $deletedCount = 0;
        $missingCount = 0;
        $failedCount = 0;
        $bytesFreed = 0;

        try {
            Absensi::whereDate('tanggal', '<', $cutoffDate->toDateString())
                ->where(function ($query) {
                    $query->whereNotNull('foto_masuk')
                          ->orWhereNotNull('foto_pulang');
                })
                ->orderBy('id')
                ->chunkById(200, function ($records) use (
                    $disk,
                    $isDryRun,
                    &$processedPaths,
                    &$checkedCount,
                    &$deletedCount,
                    &$missingCount,
                    &$failedCount,
                    &$bytesFreed
                ) {
                    foreach ($records as $absen) {
                        $photoColumns = [
                            'Masuk' => $absen->foto_masuk,
                            'Pulang' => $absen->foto_pulang,
                        ];

                        foreach ($photoColumns as $type => $relativePath) {
                            $path = is_string($relativePath) ? trim($relativePath) : '';
                            if ($path === '' || isset($processedPaths[$path])) {
                                continue;
                            }

                            $processedPaths[$path] = true;
                            $checkedCount++;

                            $this->processPhoto(
                                $disk,
                                $path,
                                $isDryRun,
                                $deletedCount,
                                $missingCount,
                                $failedCount,
                                $bytesFreed,
                                "Absensi #{$absen->id} ({$absen->tanggal} - {$type})"
                            );
                        }
                    }
                });
        } catch (\Throwable $e) {
            $failedCount++;
            $this->error('Terjadi kesalahan saat membaca data absensi: ' . $e->getMessage());
            $this->writeLog('error', 'CleanupAttendancePhotos gagal membaca database', [
                'executed_at' => $now->format('Y-m-d H:i:s') . ' WIB',
                'error' => $e->getMessage(),
                'dry_run' => $isDryRun,
            ]);

            return self::FAILURE;
        }

        $formattedSize = $this->formatBytes($bytesFreed);

        $this->newLine();
        $this->info('-----------------------------------------------------------------');
        $this->line('Status Mode      : ' . ($isDryRun ? 'Simulasi (DRY-RUN)' : 'Eksekusi Nyata'));
        $this->line("Foto Diperiksa   : {$checkedCount} referensi");
        $this->line("Foto Dihapus     : {$deletedCount} file");
        $this->line("Sudah Kosong     : {$missingCount} file");
        $this->line("Gagal Dihapus    : {$failedCount} file");
        $this->line("Ruang Dibebaskan : {$formattedSize}");
        $this->info('Data Absensi     : Tetap utuh di database');
        $this->info('=================================================================');

        $logPayload = [
            'executed_at' => $now->format('Y-m-d H:i:s') . ' WIB',
            'retention_days' => $days,
            'cutoff_before' => $cutoffDate->format('Y-m-d'),
            'checked_count' => $checkedCount,
            'deleted_count' => $deletedCount,
            'missing_count' => $missingCount,
            'failed_count' => $failedCount,
            'bytes_freed' => $bytesFreed,
            'formatted_size' => $formattedSize,
            'dry_run' => $isDryRun,
        ];

        $this->writeLog(
            $failedCount > 0 ? 'warning' : 'info',
            $isDryRun
                ? 'CleanupAttendancePhotos [DRY-RUN] selesai disimulasikan'
                : 'CleanupAttendancePhotos selesai dijalankan',
            $logPayload
        );

        if (!$isDryRun) {
            $this->persistStatus($now, $days, $checkedCount, $deletedCount, $failedCount, $bytesFreed, $formattedSize);
        }

        return self::SUCCESS;
    }

    /**
     * Memvalidasi dan menghapus satu file foto absensi jika memenuhi ketentuan keamanan.
     */
    protected function processPhoto(
        Filesystem $disk,
        string $rawPath,
        bool $isDryRun,
        int &$deletedCount,
        int &$missingCount,
        int &$failedCount,
        int &$bytesFreed,
        string $context
    ): void {
        $normalizedPath = ltrim(str_replace('\\', '/', trim($rawPath)), '/');

        if (!$this->isSafeAttendancePhotoPath($normalizedPath)) {
            $failedCount++;
            $this->warn("  [DIABAIKAN] Path tidak valid untuk dihapus: {$rawPath} ({$context})");
            $this->writeLog('warning', 'CleanupAttendancePhotos menolak path di luar direktori absen', [
                'path' => $rawPath,
                'context' => $context,
            ]);
            return;
        }

        try {
            if (!$disk->exists($normalizedPath)) {
                $missingCount++;
                return;
            }

            if (!$this->passesPhysicalPathGuard($disk, $normalizedPath)) {
                $failedCount++;
                $this->warn("  [DIABAIKAN] Lokasi fisik gagal validasi keamanan: {$normalizedPath}");
                return;
            }

            $fileSize = (int) $disk->size($normalizedPath);

            if ($isDryRun) {
                $deletedCount++;
                $bytesFreed += $fileSize;
                $this->line("  [DRY-RUN] Akan dihapus: {$normalizedPath} (" . $this->formatBytes($fileSize) . ") - {$context}");
                return;
            }

            if ($disk->delete($normalizedPath)) {
                $deletedCount++;
                $bytesFreed += $fileSize;
                $this->line("  [DIHAPUS] {$normalizedPath} (" . $this->formatBytes($fileSize) . ") - {$context}");
            } else {
                $failedCount++;
                $this->error("  [GAGAL] Tidak dapat menghapus {$normalizedPath} - {$context}");
                $this->writeLog('error', 'CleanupAttendancePhotos gagal menghapus file', [
                    'path' => $normalizedPath,
                    'context' => $context,
                ]);
            }
        } catch (\Throwable $e) {
            $failedCount++;
            $this->error("  [ERROR] {$normalizedPath}: " . $e->getMessage());
            $this->writeLog('error', 'CleanupAttendancePhotos exception saat menghapus file', [
                'path' => $normalizedPath,
                'context' => $context,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Memastikan path berada tepat di direktori absen dan bukan file lain (profil, logo, pengajuan, sertifikat).
     */
    public function isSafeAttendancePhotoPath(string $path): bool
    {
        if ($path === '' || str_contains($path, "\0")) {
            return false;
        }

        if (str_contains($path, '..') || str_contains($path, '\\') || str_contains($path, ':')) {
            return false;
        }

        if (!str_starts_with($path, self::ALLOWED_DIRECTORY . '/')) {
            return false;
        }

        if (dirname($path) !== self::ALLOWED_DIRECTORY) {
            return false;
        }

        $basename = basename($path);
        if ($basename === '' || str_starts_with($basename, '.')) {
            return false;
        }

        if (!preg_match('/^[a-zA-Z0-9_.\-]+$/', $basename)) {
            return false;
        }

        $extension = strtolower(pathinfo($basename, PATHINFO_EXTENSION));

        return in_array($extension, self::ALLOWED_EXTENSIONS, true);
    }

    /**
     * Memastikan file fisik bukan direktori dan canonical path tetap berada di dalam folder absen.
     */
    protected function passesPhysicalPathGuard(Filesystem $disk, string $normalizedPath): bool
    {
        if (!method_exists($disk, 'path')) {
            return true;
        }

        $fullPath = $disk->path($normalizedPath);
        if (is_dir($fullPath)) {
            return false;
        }

        $baseAbsenPath = realpath($disk->path(self::ALLOWED_DIRECTORY));
        $realFilePath = realpath($fullPath);

        if ($baseAbsenPath !== false && $realFilePath !== false) {
            return str_starts_with($realFilePath, $baseAbsenPath . DIRECTORY_SEPARATOR);
        }

        return true;
    }

    /**
     * Menyimpan ringkasan eksekusi terakhir untuk panel monitoring dashboard admin.
     */
    protected function persistStatus(
        Carbon $now,
        int $days,
        int $checkedCount,
        int $deletedCount,
        int $failedCount,
        int $bytesFreed,
        string $formattedSize
    ): void {
        $statusPath = storage_path('app/attendance_cleanup_status.json');
        $previous = [];

        if (file_exists($statusPath)) {
            $decoded = json_decode((string) file_get_contents($statusPath), true);
            if (is_array($decoded)) {
                $previous = $decoded;
            }
        }

        $totalDeleted = (int) ($previous['total_deleted'] ?? 0) + $deletedCount;
        $totalBytesFreed = (int) ($previous['total_bytes_freed'] ?? 0) + $bytesFreed;

        $payload = [
            'last_run_at' => $now->format('Y-m-d H:i:s'),
            'timezone' => 'Asia/Jakarta',
            'retention_days' => $days,
            'checked_count' => $checkedCount,
            'deleted_count' => $deletedCount,
            'total_deleted' => $totalDeleted,
            'failed_count' => $failedCount,
            'bytes_freed' => $bytesFreed,
            'formatted_size' => $formattedSize,
            'total_bytes_freed' => $totalBytesFreed,
            'total_formatted_size' => $this->formatBytes($totalBytesFreed),
            'status' => 'Aktif',
        ];

        $dir = dirname($statusPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($statusPath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Mencatat proses cleanup ke log utama Laravel dan channel khusus attendance_cleanup.
     */
    protected function writeLog(string $level, string $message, array $context = []): void
    {
        Log::{$level}($message, $context);

        try {
            if (config('logging.channels.attendance_cleanup')) {
                Log::channel('attendance_cleanup')->{$level}($message, $context);
            }
        } catch (\Throwable $e) {
            // Fallback diam jika channel khusus belum dikonfigurasi
        }
    }

    /**
     * Format ukuran kapasitas byte menjadi satuan terbaca.
     */
    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = $bytes > 0 ? (int) floor(log($bytes) / log(1024)) : 0;
        $pow = min($pow, count($units) - 1);

        return round($bytes / (1024 ** $pow), $precision) . ' ' . $units[$pow];
    }
}
