<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Log;
use App\Models\Reservation;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

// Admin dashboard (/admin). Stats, upcoming stays, arrivals/departures, recent logs.
class DashboardController extends Controller
{
    private const LIST_LIMIT = 5;

    public function __invoke(): View
    {
        $today = today();
        $tomorrow = today()->addDay();
        $base = fn () => Reservation::with(['accommodation', 'user', 'package', 'experiences.amenity']);

        $checkInsToday = $base()->status(Reservation::STATUS_APPROVED)->whereDate('check_in_date', $today)->get();
        $monthQuery = Reservation::whereYear('check_in_date', $today->year)->whereMonth('check_in_date', $today->month);

        return view('admin.dashboard', [
            'stats' => [
                'pending' => Reservation::status(Reservation::STATUS_PENDING)->count(),
                'checkInsToday' => $checkInsToday,
                'checkOutsTomorrow' => Reservation::status(Reservation::STATUS_CHECKED_IN)->whereDate('check_out_date', $tomorrow)->count(),
                'available' => Accommodation::where('availability_status', Accommodation::STATUS_AVAILABLE)->count(),
                'maintenance' => Accommodation::where('availability_status', Accommodation::STATUS_MAINTENANCE)->count(),
                'accommodations' => Accommodation::count(),
                'thisMonth' => (clone $monthQuery)->count(),
                'cancelledThisMonth' => (clone $monthQuery)->status(Reservation::STATUS_CANCELLED, Reservation::STATUS_DECLINED)->count(),
            ],
            'upcoming' => $base()->status(Reservation::STATUS_APPROVED)
                ->whereDate('check_in_date', '>=', $today)
                ->orderBy('check_in_date')->limit(self::LIST_LIMIT)->get(),
            'awaiting' => $base()->status(Reservation::STATUS_PENDING)
                ->orderBy('check_in_date')->limit(self::LIST_LIMIT)->get(),
            'days' => [
                ['label' => 'Today', 'date' => $today, 'items' => $this->movements($today)],
                ['label' => 'Tomorrow', 'date' => $tomorrow, 'items' => $this->movements($tomorrow)],
            ],
            'activity' => Log::with('user')->latest('dateTime')->latest('logs_id')->limit(4)->get(),
        ]);
    }

    /**
     * Arrivals and departures for one day.
     *
     * @return \Illuminate\Support\Collection<int, array{reservation: Reservation, move: string}>
     */
    private function movements(Carbon $day)
    {
        $arrivals = Reservation::with('accommodation')->status(Reservation::STATUS_APPROVED)
            ->whereDate('check_in_date', $day)->get()
            ->map(fn ($reservation) => ['reservation' => $reservation, 'move' => 'in']);

        $departures = Reservation::with('accommodation')->status(Reservation::STATUS_CHECKED_IN)
            ->whereDate('check_out_date', $day)->get()
            ->map(fn ($reservation) => ['reservation' => $reservation, 'move' => 'out']);

        return $arrivals->concat($departures)->values();
    }
}
