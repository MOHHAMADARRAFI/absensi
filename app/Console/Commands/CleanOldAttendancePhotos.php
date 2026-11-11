<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CleanOldAttendancePhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:clean-old-photos 
                            {--days=7 : Batas usia foto dalam hari yang akan dihapus (default: 7)}
                            {--dry-run : Menjalankan simulasi tanpa menghapus file sebenarnya}
                            {--disk=public : Nama disk storage yang digunakan (default: public)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menghapus file foto absensi masuk dan pulang yang berusia lebih dari 7 hari untuk menghemat kapasitas storage server tanpa menghapus data absensi di database.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        if ($days <= 0) {
            $days = 7;
        }

        $isDryRun = (bool) $this->option('dry-run');

        $now = Carbon::now('Asia/Jakarta');
        $cutoffDate = $now->copy()->subDays($days)->startOfDay();
        $cutoffTimestamp = $now->copy()->subDays($days)->timestamp;

        $this->info("=============================================================");
        $this->info("  Pembersihan Foto Absensi SIAP PKL Kecamatan Cikampek");
        $this->info("=============================================================");
        $this->info("Waktu Sekarang   : " . $now->format('Y-m-d H:i:s') . " WIB");
        $this->info("Batas Usia       : {$days} hari");
        $this->info("Batas Tanggal    : Sebelum " . $cutoffDate->format('Y-m-d'));

        if ($isDryRun) {
            $this->warn("[DRY-RUN] Mode simulasi aktif. Tidak ada file yang akan dihapus.");
        }

        Log::info("CleanOldAttendancePhotos: Memulai proses pembersihan foto absensi (batas: > {$days} hari / sebelum {$cutoffDate->format('Y-m-d')})" . ($isDryRun ? " [DRY-RUN]" : ""));

        $diskName = $this->option('disk') ?: 'public';
        $disk = Storage::disk($diskName);
        $processedFiles = [];
        $deletedCount = 0;
        $totalBytesFreed = 0;
        $errorCount = 0;

        // 1. Cari berdasarkan data absensi di database yang tanggalnya lebih dari batas hari
        try {
            $oldAbsensis = Absensi::where('tanggal', '<', $cutoffDate->toDateString())
                ->where(function ($query) {
                    $query->whereNotNull('foto_masuk')
                          ->orWhereNotNull('foto_pulang');
                })
                ->get();

            $this->line("\n[1/2] Memeriksa record absensi lama dari database (" . $oldAbsensis->count() . " record ditemukan)...");

            foreach ($oldAbsensis as $absen) {
                // Periksa foto masuk
                if (!empty($absen->foto_masuk)) {
                    $this->processPhotoFile(
                        $disk,
                        $absen->foto_masuk,
                        $cutoffTimestamp,
                        $isDryRun,
                        $processedFiles,
                        $deletedCount,
                        $totalBytesFreed,
                        $errorCount,
                        "Absensi ID: {$absen->id} (Tgl: {$absen->tanggal}, Masuk)"
                    );
                }

                // Periksa foto pulang
                if (!empty($absen->foto_pulang)) {
                    $this->processPhotoFile(
                        $disk,
                        $absen->foto_pulang,
                        $cutoffTimestamp,
                        $isDryRun,
                        $processedFiles,
                        $deletedCount,
                        $totalBytesFreed,
                        $errorCount,
                        "Absensi ID: {$absen->id} (Tgl: {$absen->tanggal}, Pulang)"
                    );
                }
            }
        } catch (\Exception $e) {
            $this->warn("\n[1/2] Peringatan koneksi database (" . $e->getMessage() . "). Melanjutkan pembersihan langsung dari folder storage...");
            Log::warning("CleanOldAttendancePhotos: Query database tidak tersedia: " . $e->getMessage());
        }

        // 2. Periksa direktori 'absen' untuk memastikan tidak ada file foto absensi yatim (orphan) > 7 hari
        $this->line("\n[2/2] Memeriksa file foto di direktori disk [{$diskName}] absen/...");
        if ($disk->exists('absen')) {
            $allFiles = $disk->files('absen');
            foreach ($allFiles as $filePath) {
                // Lewati jika sudah diproses pada langkah 1
                if (isset($processedFiles[$filePath])) {
                    continue;
                }

                $this->processPhotoFile(
                    $disk,
                    $filePath,
                    $cutoffTimestamp,
                    $isDryRun,
                    $processedFiles,
                    $deletedCount,
                    $totalBytesFreed,
                    $errorCount,
                    "File Direktori Absen"
                );
            }
        }

        // Ringkasan hasil
        $formattedBytes = $this->formatBytes($totalBytesFreed);

        $this->newLine();
        $this->info("=============================================================");
        $this->info("  Ringkasan Hasil Pembersihan Foto");
        $this->info("=============================================================");
        $this->line("Status Eksekusi  : " . ($isDryRun ? "Simulasi (DRY-RUN)" : "Berhasil Dijalankan"));
        $this->line("Foto Dihapus     : {$deletedCount} file");
        $this->line("Kapasitas Hemat  : {$formattedBytes}");
        if ($errorCount > 0) {
            $this->warn("Gagal Dihapus    : {$errorCount} file");
        }
        $this->info("Data Database    : 100% Aman & Utuh (Tidak ada record yang dihapus)");
        $this->info("=============================================================");

        if ($isDryRun) {
            Log::info("CleanOldAttendancePhotos [DRY-RUN]: Terdeteksi {$deletedCount} file foto ({$formattedBytes}) yang memenuhi syarat untuk dihapus.");
        } else {
            Log::info("CleanOldAttendancePhotos: Selesai. {$deletedCount} file foto berhasil dihapus ({$formattedBytes}). Batas usia: {$days} hari.");
        }

        return Command::SUCCESS;
    }

    /**
     * Memproses dan memvalidasi satu file foto sebelum dihapus.
     */
    protected function processPhotoFile(
        $disk,
        string $filePath,
        int $cutoffTimestamp,
        bool $isDryRun,
        array &$processedFiles,
        int &$deletedCount,
        int &$totalBytesFreed,
        int &$errorCount,
        string $context
    ): void {
        // Tandai sudah diproses agar tidak diproses ganda
        $processedFiles[$filePath] = true;

        // Validasi keamanan path: Hanya file di dalam folder 'absen/' dengan format foto absensi yang sah
        if (!$this->isSafeAttendancePhotoPath($filePath)) {
            return;
        }

        // Cek apakah file benar-benar ada di storage
        if (!$disk->exists($filePath)) {
            return;
        }

        try {
            $fileTimestamp = $disk->lastModified($filePath);

            // Jika nama file berisi timestamp absensi sah, pertimbangkan juga untuk mengantisipasi mtime filesystem yang ter-reset saat backup/restore/copy
            if (preg_match('/^[0-9]+_(?:masuk|pulang)_([0-9]+)\.[a-zA-Z0-9]+$/', basename($filePath), $matches)) {
                $filenameTimestamp = (int) $matches[1];
                if ($filenameTimestamp > 0) {
                    $fileTimestamp = min($fileTimestamp, $filenameTimestamp);
                }
            }

            // Validasi usia file: Foto yang berusia <= 7 hari (timestamp >= cutoffTimestamp) WAJIB tetap tersimpan!
            // Hanya foto yang usianya strictly > 7 hari (timestamp < cutoffTimestamp) yang boleh dihapus.
            if ($fileTimestamp >= $cutoffTimestamp) {
                // File masih dalam batas retensi (<= 7 hari), jangan disentuh!
                return;
            }

            $fileSize = $disk->size($filePath);

            if ($isDryRun) {
                $this->line("  [AKAN DIHAPUS] {$filePath} (" . $this->formatBytes($fileSize) . ") - {$context}");
                $deletedCount++;
                $totalBytesFreed += $fileSize;
            } else {
                $deleted = $disk->delete($filePath);
                if ($deleted) {
                    $this->line("  [DIHAPUS] {$filePath} (" . $this->formatBytes($fileSize) . ") - {$context}");
                    $deletedCount++;
                    $totalBytesFreed += $fileSize;
                } else {
                    $this->error("  [GAGAL] Gagal menghapus: {$filePath}");
                    $errorCount++;
                    Log::error("CleanOldAttendancePhotos: Gagal menghapus file: {$filePath}");
                }
            }
        } catch (\Exception $e) {
            $errorCount++;
            $this->error("  [ERROR] {$filePath}: " . $e->getMessage());
            Log::error("CleanOldAttendancePhotos Exception pada {$filePath}: " . $e->getMessage());
        }
    }

    /**
     * Validasi ketat bahwa path adalah foto absensi yang sah dan aman.
     * Mencegah directory traversal atau penghapusan file di luar storage/app/public/absen.
     */
    protected function isSafeAttendancePhotoPath(string $path): bool
    {
        // 1. Tidak boleh kosong
        if (empty(trim($path))) {
            return false;
        }

        // 2. Wajib diawali dengan 'absen/'
        if (!str_starts_with($path, 'absen/')) {
            return false;
        }

        // 3. Mencegah directory traversal
        if (str_contains($path, '..') || str_contains($path, '\\') || str_contains($path, ':')) {
            return false;
        }

        // 4. Direktori harus tepat 'absen'
        if (dirname($path) !== 'absen') {
            return false;
        }

        // 5. Nama file harus sesuai pola nama foto absensi: {user_id}_{masuk|pulang}_{timestamp}.{ext}
        $fileName = basename($path);
        if (!preg_match('/^[0-9]+_(masuk|pulang)_[0-9]+\.[a-zA-Z0-9]+$/', $fileName)) {
            return false;
        }

        return true;
    }

    /**
     * Format ukuran byte menjadi format yang mudah dibaca (KB, MB, GB).
     */
    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
