<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use Illuminate\Support\Facades\Auth;

abstract class AdminController extends Controller
{
    protected function logAction(string $action): void
    {
        Log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'dateTime' => now(),
        ]);
    }
}
