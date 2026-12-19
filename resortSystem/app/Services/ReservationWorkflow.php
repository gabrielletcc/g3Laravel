<?php

namespace App\Services;

use App\Exceptions\ReservationConflictException;
use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Every status change a staff member can make on a reservation, in one place.
 * Each step checks the current status, updates the row, keeps the
 * accommodation's availability in step and writes an Activity log line.
 */
class ReservationWorkflow
{
    public function __construct(
        private ActivityLogger $logger,
        private GuestMailer $mailer,
    ) {
    }

    /**
     * @throws ReservationConflictException when the dates overlap an approved or checked-in stay
     */
    public function approve(Reservation $reservation, ?string $note = null): Reservation
    {
        $this->ensureStatus($reservation, Reservation::STATUS_PENDING, 'approved');

        $reservation = DB::transaction(function () use ($reservation, $note) {
            // Lock the accommodation row so two staff can't approve overlapping stays at once.
            Accommodation::whereKey($reservation->accommodation_id)->lockForUpdate()->first();

            if ($conflict = $reservation->conflictingReservation()) {
                throw new ReservationConflictException($reservation, $conflict);
            }

            $reservation->update([
                'status' => Reservation::STATUS_APPROVED,
                'staff_note' => $note,
                'approved_at' => now(),
            ]);

            $this->logger->record("Approved reservation {$reservation->code} ({$this->accommodationName($reservation)})");

            return $reservation;
        });

        // Sent once the approval is saved, so a rolled-back approval never emails anyone.
        $this->mailer->approved($reservation);

        return $reservation;
    }

    /** Undo for the toast right after approving: back to Pending. */
    public function undoApproval(Reservation $reservation): Reservation
    {
        $this->ensureStatus($reservation, Reservation::STATUS_APPROVED, 'moved back to pending');

        $reservation->update(['status' => Reservation::STATUS_PENDING, 'staff_note' => null, 'approved_at' => null]);
        $this->logger->record("Undid approval of reservation {$reservation->code}");

        return $reservation;
    }

    public function decline(Reservation $reservation, string $reason, ?string $message = null): Reservation
    {
        $this->ensureStatus($reservation, Reservation::STATUS_PENDING, 'declined');

        $reservation->update([
            'status' => Reservation::STATUS_DECLINED,
            'decline_reason' => $reason,
            'staff_note' => $message,
            'declined_at' => now(),
        ]);

        $this->logger->record("Declined reservation {$reservation->code} ({$reason})");
        $this->mailer->declined($reservation);

        return $reservation;
    }

    public function checkIn(Reservation $reservation, bool $paymentReceived = false): Reservation
    {
        $this->ensureStatus($reservation, Reservation::STATUS_APPROVED, 'checked in');

        return DB::transaction(function () use ($reservation, $paymentReceived) {
            $reservation->update(['status' => Reservation::STATUS_CHECKED_IN, 'checked_in_at' => now()]);
            $reservation->accommodation?->update(['availability_status' => Accommodation::STATUS_OCCUPIED]);

            $this->logger->record(
                "Checked in guest for {$reservation->code} ({$this->accommodationName($reservation)})"
                .($paymentReceived ? ' · payment received in full' : '')
            );

            return $reservation;
        });
    }

    /**
     * @param  string  $accommodationStatus  available | maintenance, chosen by housekeeping
     */
    public function checkOut(Reservation $reservation, string $accommodationStatus): Reservation
    {
        $this->ensureStatus($reservation, Reservation::STATUS_CHECKED_IN, 'checked out');

        return DB::transaction(function () use ($reservation, $accommodationStatus) {
            $reservation->update(['status' => Reservation::STATUS_CHECKED_OUT, 'checked_out_at' => now()]);
            $reservation->accommodation?->update(['availability_status' => $accommodationStatus]);

            $label = Accommodation::STATUSES[$accommodationStatus];
            $this->logger->record("Checked out guest for {$reservation->code} · {$this->accommodationName($reservation)} set to {$label}");

            return $reservation;
        });
    }

    /**
     * A booking made at the front desk. Saved as Approved straight away.
     *
     * @param  array{guest_name: string, user_id?: int|null, accommodation_id: int, check_in_date: string, check_out_date: string}  $data
     */
    public function createWalkIn(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            $accommodation = Accommodation::whereKey($data['accommodation_id'])->lockForUpdate()->firstOrFail();

            $isFree = Accommodation::whereKey($accommodation->getKey())
                ->freeBetween($data['check_in_date'], $data['check_out_date'])
                ->exists();

            if (! $isFree) {
                throw ValidationException::withMessages([
                    'accommodation_id' => "{$accommodation->accommodation_name} is no longer free for these dates.",
                ]);
            }

            $customer = isset($data['user_id']) ? User::customers()->find($data['user_id']) : null;
            $name = $customer?->name ?? $data['guest_name'];
            $nights = Carbon::parse($data['check_in_date'])->diffInDays(Carbon::parse($data['check_out_date']));
            $total = $nights * (float) $accommodation->price_per_night;

            $reservation = Reservation::create([
                'user_id' => $customer?->getKey(),
                'accommodation_id' => $accommodation->getKey(),
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'first_name' => str($name)->before(' ')->toString(),
                'last_name' => str($name)->contains(' ') ? str($name)->after(' ')->toString() : null,
                'email' => $customer?->email,
                'villa_total' => $total,
                'total_price' => $total,
                'status' => Reservation::STATUS_APPROVED,
                'source' => Reservation::SOURCE_WALK_IN,
                'approved_at' => now(),
            ]);

            $this->logger->record("Added walk-in reservation {$reservation->code} for {$name} ({$accommodation->accommodation_name})");

            return $reservation;
        });
    }

    /**
     * The guest cancels their own stay from "My reservations". The policy has
     * already checked ownership; the status is re-checked under a row lock so
     * a staff check-in at the same moment can't be overridden.
     */
    public function cancelByGuest(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation = Reservation::query()->lockForUpdate()->findOrFail($reservation->getKey());

            if (! $reservation->canBeCancelledByGuest()) {
                throw ValidationException::withMessages([
                    'status' => "{$reservation->code} is {$reservation->status_label}, so it can’t be cancelled online.",
                ]);
            }

            $reservation->update([
                'status' => Reservation::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            $this->logger->record("Guest cancelled reservation {$reservation->code}");

            return $reservation;
        });
    }

    private function ensureStatus(Reservation $reservation, string $expected, string $verb): void
    {
        if ($reservation->status !== $expected) {
            throw ValidationException::withMessages([
                'status' => "{$reservation->code} is {$reservation->status_label}, so it can’t be {$verb}.",
            ]);
        }
    }

    private function accommodationName(Reservation $reservation): string
    {
        return $reservation->accommodation?->accommodation_name ?? 'deleted accommodation';
    }
}
