<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LogFilterRequest;
use App\Models\Log;
use App\Models\User;
use App\Services\ActivityLogger;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

// Admin > Logs (admin only). List with filters + CSV export.
class LogController extends Controller
{
    private const PER_PAGE = 20;

    public function index(LogFilterRequest $request): View
    {
        $filters = $request->filters();

        return view('admin.logs.index', [
            'logs' => Log::with('user')->filter($filters)
                ->latest('dateTime')->latest('logs_id')
                ->paginate(self::PER_PAGE)->withQueryString(),
            'filters' => $filters,
            'staff' => User::staff()->orderBy('name')->get(['user_id', 'name']),
        ]);
    }

    // Export CSV with the current filters
    public function export(LogFilterRequest $request, ActivityLogger $logger): StreamedResponse
    {
        $filters = $request->filters();
        $name = sprintf('logs_%s_to_%s.csv', $filters['from'] ?? 'start', $filters['to'] ?? today()->toDateString());

        $logger->record('Exported activity logs');

        return response()->streamDownload(function () use ($filters) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel opens it as UTF-8, otherwise ₱ and quotes come out garbled
            fputcsv($out, ['log_id', 'user', 'action', 'date_time'], escape: '');

            Log::with('user')->filter($filters)->latest('dateTime')->latest('logs_id')
                ->chunk(500, function ($logs) use ($out) {
                    foreach ($logs as $log) {
                        fputcsv($out, [$log->code, $log->user?->name ?? 'Deleted user', $log->action, $log->dateTime->format('Y-m-d H:i')], escape: '');
                    }
                });

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
