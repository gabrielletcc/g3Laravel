<?php

namespace App\Http\Controllers\Admin;

use App\Models\Accommodation;
use App\Models\Reservation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends AdminController
{
    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'arrivals' => Reservation::whereDate('check_in_date', $today)->where('status', '!=', 'cancelled')->count(),
            'departures' => Reservation::whereDate('check_out_date', $today)->where('status', '!=', 'cancelled')->count(),
            'pending' => Reservation::where('status', 'pending')->count(),
            'pending_total' => Reservation::where('status', 'pending')->sum('total_price'),
            'villas_total' => Accommodation::count(),
            'villas_occupied' => Reservation::where('status', '!=', 'cancelled')
                ->whereDate('check_in_date', '<=', $today)
                ->whereDate('check_out_date', '>', $today)
                ->distinct()
                ->count('accommodation_id'),
            'confirmed_revenue' => Reservation::where('status', 'confirmed')->sum('total_price'),
        ];

        $upcoming = DB::table('reservations')
            ->select('reservations.*', 'accommodations.accommodation_name')
            ->join('accommodations', 'reservations.accommodation_id', '=', 'accommodations.accommodation_id')
            ->where('reservations.status', '!=', 'cancelled')
            ->whereDate('reservations.check_in_date', '>=', $today)
            ->orderBy('reservations.check_in_date')
            ->limit(6)
            ->get();

        $villas = Accommodation::orderBy('price_per_night')->get()->map(function ($villa) use ($today) {
            $occupied = Reservation::where('accommodation_id', $villa->accommodation_id)
                ->where('status', '!=', 'cancelled')
                ->whereDate('check_in_date', '<=', $today)
                ->whereDate('check_out_date', '>', $today)
                ->exists();

            $villa->today_status = $villa->availability_status === 'unavailable'
                ? 'Unavailable'
                : ($occupied ? 'Occupied' : 'Available');

            return $villa;
        });

        $week = collect(range(0, 6))->map(function ($offset) use ($today, $stats) {
            $day = $today->copy()->addDays($offset);
            $booked = Reservation::where('status', '!=', 'cancelled')
                ->whereDate('check_in_date', '<=', $day)
                ->whereDate('check_out_date', '>', $day)
                ->distinct()
                ->count('accommodation_id');

            return [
                'label' => $day->format('D'),
                'booked' => $booked,
                'percent' => $stats['villas_total'] > 0 ? round($booked / $stats['villas_total'] * 100) : 0,
            ];
        });

        $activity = DB::table('logs')
            ->select('logs.action', 'logs.dateTime', 'users.name')
            ->leftJoin('users', 'logs.user_id', '=', 'users.user_id')
            ->orderByDesc('logs.dateTime')
            ->limit(6)
            ->get();

        return view('admin.Dashboard', compact('stats', 'upcoming', 'villas', 'week', 'activity', 'today'));
    }
}
