<?php

namespace App\View\Composers;

use App\Models\Accommodation;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Data for the admin sidebar on every page: the signed-in user, the pending
 * badge and the counts behind the "Tonight" card.
 */
class AdminSidebarComposer
{
    public function __construct(private Request $request)
    {
    }

    public function compose(View $view): void
    {
        $today = today();

        $view->with([
            'me' => $this->request->user(),
            'tonight' => [
                'arrivals' => Reservation::status(Reservation::STATUS_APPROVED)->whereDate('check_in_date', $today)->count(),
                'departures' => Reservation::status(Reservation::STATUS_CHECKED_IN)->whereDate('check_out_date', $today)->count(),
                'pending' => Reservation::status(Reservation::STATUS_PENDING)->count(),
                'occupied' => Accommodation::where('availability_status', Accommodation::STATUS_OCCUPIED)->count(),
                'total' => Accommodation::count(),
            ],
        ]);
    }
}
