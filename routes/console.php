<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled Tasks
|--------------------------------------------------------------------------
| Penjadwalan di Laravel 11+ didefinisikan di sini (bukan di
| app/Console/Kernel.php). Jalankan `php artisan schedule:run` lewat cron
| tiap menit di server agar tugas-tugas ini benar-benar berjalan.
*/

// Prune cache lama tiap 6 jam untuk mencegah penumpukan memori/baris tabel.
Schedule::command('cache:prune')
    ->everySixHours()
    ->onFailure(fn () => Log::warning('Cache pruning failed'));

// Bersihkan batch job lama dari queue setiap hari.
Schedule::command('queue:prune-batches')
    ->daily()
    ->onFailure(fn () => Log::warning('Queue batch pruning failed'));

// Pantau dan catat penggunaan memori setiap hari.
Schedule::command('app:monitor-memory')->dailyAt('02:00');
