<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\ExpirePendingUsers;
use Illuminate\Support\Facades\Schedule;   // ✅ ADD THIS
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Jobs\ChangeStatusJob;



Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::job(new ChangeStatusJob)
    ->everyMinute()
    ->withoutOverlapping();

// Schedule::call(function () {
//      Log::channel('scheduler')->info('ExpirePendingUsers job started', [
//         'time' => now()->toDateTimeString(),
//     ]);

//     $count = User::where('status', 'pending')
//         ->whereDate('created_at', '2026-01-11') // ✅ correct
//         ->update(['status' => 'expired']);

//     Log::channel('scheduler')->info('ExpirePendingUsers job finished', [
//         'updated_records' => $count,
//     ]);
// })->everyMinute();
