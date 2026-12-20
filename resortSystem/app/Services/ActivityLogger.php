<?php

namespace App\Services;

use App\Models\Log;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

// Writes to the activity log: $logger->record('Did something');
class ActivityLogger
{
    public function record(string $action, ?User $user = null): Log
    {
        $user ??= Auth::user();

        return Log::create([
            'user_id' => $user?->getKey(),
            'action' => mb_strimwidth($action, 0, 255, '…'),
            'dateTime' => now(),
        ]);
    }
}
