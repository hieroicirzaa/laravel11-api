<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Daftarkan custom Artisan commands-mu (jika ada).
     *
     * @var array<int, class-string>
     */
    protected $commands = [
        // \App\Console\Commands\ContohCommand::class,
    ];

    /**
     * Definisikan semua jadwal tugas (scheduler).
     */
    protected function schedule(Schedule $schedule): void
    {
        // === PRUNE TOKEN SANCTUM YANG KADALUARSA ===
        // --hours: berapa jam setelah expired token akan di-prune dari DB.
        // Set di .env bila perlu, default 24 jam.
        $hours = (int) env('SANCTUM_PRUNE_HOURS', 24);

        $schedule->command("sanctum:prune --hours={$hours}")
            ->dailyAt('02:00')     // jalan tiap hari jam 02:00
            ->onOneServer()        // aman untuk multi-server
            ->withoutOverlapping() // hindari overlap job sama
            ->runInBackground();   // (opsional) eksekusi background

        // === CONTOH LAIN (opsional) ===
        // Prune batch queue task lama (kalau pakai batching)
        // $schedule->command('queue:prune-batches --hours=24')->daily();

        // Jalankan model prune bila pakai trait Prunable
        // $schedule->command('model:prune')->daily();

        // Backup/log rotation dsb bisa ditaruh di sini juga.
    }

    /**
     * Timezone untuk scheduler. Pakai setting app.timezone.
     */
    protected function scheduleTimezone(): string|\DateTimeZone|null
    {
        return config('app.timezone', 'UTC');
    }

    /**
     * Loader untuk commands & route console.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
