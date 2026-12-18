
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Transaction;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Otomatis batalkan pesanan setelah 15 menit
Schedule::call(function () {
    Transaction::where('status', 'Pending')
        ->whereNotNull('expired_at')
        ->where('expired_at', '<=', now())
        ->update([
            'status' => 'Dibatalkan',
        ]);
})->everyMinute();