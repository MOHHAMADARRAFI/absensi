# ====================================================================
# Registrasi Otomatis Windows Task Scheduler untuk Laravel SIAP PKL
# Jalankan PowerShell ini dengan 'Run as Administrator'
# ====================================================================

$TaskName = "Laravel_Scheduler_SIAP_PKL"
$PhpExe = "C:\laragon\bin\php\php-8.2.29-Win32-vs16-x64\php.exe"
$ProjectDir = "C:\Users\User\absensi"
$Arguments = "artisan schedule:run"

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host " Registrasi Windows Task Scheduler SIAP PKL" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

# 1. Action: Jalankan PHP dengan argumen artisan schedule:run
$Action = New-ScheduledTaskAction -Execute $PhpExe -Argument $Arguments -WorkingDirectory $ProjectDir

# 2. Trigger: Setiap 1 menit tanpa henti (indefinitely)
$Trigger = New-ScheduledTaskTrigger -Once -At (Get-Date) -RepetitionInterval (New-TimeSpan -Minutes 1)

# 3. Settings: Berjalan di background, izinkan baterai/AC, restart jika gagal
$Settings = New-ScheduledTaskSettingsSet -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries -StartWhenAvailable -ExecutionTimeLimit (New-TimeSpan -Minutes 10)

# 4. Daftarkan Task
try {
    # Hapus task lama jika sudah ada
    Unregister-ScheduledTask -TaskName $TaskName -Confirm:$false -ErrorAction SilentlyContinue

    # Buat task baru menggunakan akun SYSTEM (background service)
    Register-ScheduledTask -TaskName $TaskName -Action $Action -Trigger $Trigger -Settings $Settings -User "SYSTEM" -Description "Memanggil Laravel Scheduler SIAP PKL setiap 1 menit untuk auto-mark-absent dan pembersihan foto absensi harian 01:00 WIB"

    Write-Host "`n[SUKSES] Task '$TaskName' berhasil didaftarkan ke Windows Task Scheduler!" -ForegroundColor Green
    Write-Host "Trigger      : Berjalan otomatis setiap 1 menit (24/7 background)." -ForegroundColor Green
    Write-Host "PHP Path     : $PhpExe" -ForegroundColor Green
    Write-Host "Project Path : $ProjectDir" -ForegroundColor Green
    Write-Host "Log Output   : $ProjectDir\storage\logs\scheduler.log" -ForegroundColor Green
} catch {
    Write-Host "`n[GAGAL] Gagal mendaftarkan task: $_" -ForegroundColor Red
    Write-Host "Pastikan PowerShell dijalankan sebagai Administrator (Run as Administrator)." -ForegroundColor Yellow
}

