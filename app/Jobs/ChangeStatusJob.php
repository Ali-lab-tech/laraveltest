<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Jobs\ChangeStatusJob;
class ChangeStatusJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         Log::channel('scheduler')->info('ExpirePendingUsers job started from job', [
        'time' => now()->toDateTimeString(),
    ]);

    $count = User::where('status', 'pending')
        ->whereDate('created_at', '2026-01-11') // ✅ correct
        ->update(['status' => 'expired']);

    Log::channel('scheduler')->info('ExpirePendingUsers job finished from job', [
        'updated_records' => $count,
    ]);
    }
}
