<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveReservationRequest;
use App\Http\Requests\Admin\CheckInRequest;
use App\Http\Requests\Admin\CheckOutRequest;
use App\Http\Requests\Admin\DeclineReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Accommodation;
use App\Models\Reservation;
use App\Services\ReservationWorkflow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * The buttons on a reservation row: Approve (with Undo), Decline, Check in,
 * Check out. The rules for each step live in ReservationWorkflow.
 */
class ReservationStatusController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ReservationWorkflow $workflow)
    {
    }

    public function approve(ApproveReservationRequest $request, Reservation $reservation): JsonResponse|RedirectResponse
    {
        $this->workflow->approve($reservation, $request->validated('note'));

        return $this->updated($request, $reservation, "{$reservation->code} approved");
    }

    public function undoApproval(Request $request, Reservation $reservation): JsonResponse|RedirectResponse
    {
        $this->workflow->undoApproval($reservation);

        return $this->updated($request, $reservation, "{$reservation->code} is pending again");
    }

    public function decline(DeclineReservationRequest $request, Reservation $reservation): JsonResponse|RedirectResponse
    {
        $this->workflow->decline($reservation, $request->validated('reason'), $request->validated('message'));

        return $this->updated($request, $reservation, "{$reservation->code} declined · guest notified");
    }

    public function checkIn(CheckInRequest $request, Reservation $reservation): JsonResponse|RedirectResponse
    {
        $this->workflow->checkIn($reservation, $request->boolean('paid'));

        return $this->updated(
            $request,
            $reservation,
            "{$reservation->guest_name} checked in · {$reservation->accommodation?->accommodation_name} is now Occupied",
        );
    }

    public function checkOut(CheckOutRequest $request, Reservation $reservation): JsonResponse|RedirectResponse
    {
        $after = $request->validated('after');
        $this->workflow->checkOut($reservation, $after);

        return $this->updated(
            $request,
            $reservation,
            "{$reservation->guest_name} checked out · {$reservation->accommodation?->accommodation_name} set to ".Accommodation::STATUSES[$after],
        );
    }

    private function updated(Request $request, Reservation $reservation, string $message): JsonResponse|RedirectResponse
    {
        $reservation->refresh()->load(['accommodation', 'user']);

        return $this->respond($request, $message, [
            'reservation' => (new ReservationResource($reservation))->resolve($request),
            'pending_count' => Reservation::status(Reservation::STATUS_PENDING)->count(),
        ]);
    }
}
