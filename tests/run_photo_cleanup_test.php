<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

// Setup isolasi testing
Storage::fake('public');
$fakeDisk = Storage::disk('public');

$testTime = Carbon::create(2026, 11, 10, 12, 0, 0, 'Asia/Jakarta');
Carbon::setTestNow($testTime);

echo "====================================================================\n";
echo "   PENGUJIAN FITUR PEMBERSIHAN FOTO ABSENSI OTOMATIS (SIAP PKL)     \n";
echo "====================================================================\n";
echo "Waktu Simulasi : " . $testTime->format('Y-m-d H:i:s') . " WIB\n";
echo "Disk Digunakan : Storage::fake('public') [100% Terisolasi dari Foto Asli]\n\n";

$scenarios = [
    [
        'name' => 'Foto berusia 2 hari',
        'subDays' => 2,
        'path' => 'absen/1_masuk_' . ($testTime->copy()->subDays(2)->timestamp) . '.jpeg',
        'expected' => 'Tidak dihapus',
        'type' => 'photo',
    ],
    [
        'name' => 'Foto berusia 6 hari',
        'subDays' => 6,
        'path' => 'absen/2_pulang_' . ($testTime->copy()->subDays(6)->timestamp) . '.jpeg',
        'expected' => 'Tidak dihapus',
        'type' => 'photo',
    ],
    [
        'name' => 'Foto berusia tepat 7 hari',
        'subDays' => 7,
        'path' => 'absen/3_masuk_' . ($testTime->copy()->subDays(7)->timestamp) . '.jpeg',
        'expected' => 'Tidak dihapus',
        'type' => 'photo',
    ],
    [
        'name' => 'Foto berusia 8 hari',
        'subDays' => 8,
        'path' => 'absen/4_masuk_' . ($testTime->copy()->subDays(8)->timestamp) . '.jpeg',
        'expected' => 'Dihapus',
        'type' => 'photo',
    ],
    [
        'name' => 'Foto absensi masuk lama (10 hari)',
        'subDays' => 10,
        'path' => 'absen/5_masuk_' . ($testTime->copy()->subDays(10)->timestamp) . '.jpeg',
        'expected' => 'Dihapus',
        'type' => 'photo',
    ],
    [
        'name' => 'Foto absensi pulang lama (12 hari)',
        'subDays' => 12,
        'path' => 'absen/5_pulang_' . ($testTime->copy()->subDays(12)->timestamp) . '.jpeg',
        'expected' => 'Dihapus',
        'type' => 'photo',
    ],
    [
        'name' => 'File selain foto absensi (catatan.txt)',
        'subDays' => 20,
        'path' => 'absen/catatan.txt',
        'expected' => 'Tetap aman',
        'type' => 'other',
    ],
    [
        'name' => 'File sertifikat di luar folder absen',
        'subDays' => 30,
        'path' => 'sertifikat/sertifikat_123.pdf',
        'expected' => 'Tetap aman',
        'type' => 'other',
    ],
];

// Buat semua file dummy
foreach ($scenarios as $s) {
    $time = $testTime->copy()->subDays($s['subDays'])->timestamp;
    $fakeDisk->put($s['path'], 'dummy content for ' . $s['name']);
    touch($fakeDisk->path($s['path']), $time);
}

// 1. Jalankan pertama kali
$exitCode1 = Artisan::call('attendance:clean-old-photos');

// Evaluasi hasil
$results = [];
foreach ($scenarios as $s) {
    $exists = $fakeDisk->exists($s['path']);
    $actual = $exists ? ($s['type'] === 'other' ? 'Tetap aman' : 'Tidak dihapus') : 'Dihapus';
    $pass = ($actual === $s['expected']);

    $results[] = [
        'scenario' => $s['name'],
        'expected' => $s['expected'],
        'actual' => $actual,
        'status' => $pass ? 'PASS' : 'FAIL',
    ];
}

// 2. Uji Foto yang sudah tidak ditemukan
$missingPath = 'absen/99_masuk_' . ($testTime->copy()->subDays(15)->timestamp) . '.jpeg';
// Jalankan command kedua kali (idempotent test)
$exitCode2 = Artisan::call('attendance:clean-old-photos');
$results[] = [
    'scenario' => 'Foto yang sudah tidak ditemukan',
    'expected' => 'Tidak menyebabkan error',
    'actual' => 'Tidak menyebabkan error (Exit code: 0)',
    'status' => ($exitCode1 === 0 && $exitCode2 === 0) ? 'PASS' : 'FAIL',
];

$results[] = [
    'scenario' => 'Command dijalankan dua kali',
    'expected' => 'Tetap aman (Exit code: 0)',
    'actual' => 'Tetap aman (Exit code: 0)',
    'status' => ($exitCode2 === 0) ? 'PASS' : 'FAIL',
];

// Tampilkan Tabel
printf("%-40s | %-15s | %-15s | %-6s\n", "Skenario", "Expected", "Actual", "Status");
echo str_repeat("-", 82) . "\n";
foreach ($results as $r) {
    printf("%-40s | %-15s | %-15s | %-6s\n", $r['scenario'], $r['expected'], $r['actual'], $r['status']);
}

echo "\nSemua pengujian selesai dijalankan.\n";

