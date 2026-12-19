<?php

namespace App\Exceptions;

use App\Models\Reservation;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Thrown when approving a reservation would double-book its accommodation.
 * Answers 409 with the details the "Can’t approve" dialog shows.
 */
class ReservationConflictException extends Exception
{
    public function __construct(public Reservation $reservation, public Reservation $conflict)
    {
        parent::__construct(self::describe($reservation, $conflict));
    }

    public static function describe(Reservation $reservation, Reservation $conflict): string
    {
        $day = $reservation->check_in_date->greaterThan($conflict->check_in_date)
            ? $reservation->check_in_date
            : $conflict->check_in_date;

        return sprintf(
            '%s is already booked on %s by %s (%s). Approving this would double-book it.',
            $reservation->accommodation?->accommodation_name ?? 'This accommodation',
            $day->format('M j'),
            $conflict->code,
            strtolower($conflict->status_label),
        );
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $this->getMessage(), 'conflict' => true], 409);
        }

        return back()->withErrors(['status' => $this->getMessage()]);
    }
}
