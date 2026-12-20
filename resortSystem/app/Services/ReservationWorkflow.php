<?php

namespace App\Services;

use App\Exceptions\ReservationConflictException;
use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\ReservationExperience;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// All reservation status changes. Handles villa status, logs and emails.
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
            // lock the villa so two approvals can't overlap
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

        // email only after it's saved
        $this->mailer->approved($reservation);

        return $reservation;
    }

    // Undo button after approving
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
     * @param  string  $accommodationStatus  what the villa becomes after: available or maintenance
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
     * Front desk booking, saved as approved. Add-ons are included in the total.
     *
     * @param  array{guest_name: string, user_id?: int|null, accommodation_id: int, check_in_date: string, check_out_date: string, amenities?: array<int, int|null>|null}  $data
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

            // Same rule as online booking: the whole group has to fit.
            $guests = (int) $data['adults'] + (int) $data['children'];
            if ($accommodation->capacity < $guests) {
                throw ValidationException::withMessages([
                    'accommodation_id' => "{$accommodation->accommodation_name} sleeps up to {$accommodation->capacity}, but this group has {$guests}.",
                ]);
            }

            $customer = isset($data['user_id']) ? User::customers()->find($data['user_id']) : null;
            $name = trim($data['first_name'].' '.$data['last_name']);
            $nights = Carbon::parse($data['check_in_date'])->diffInDays(Carbon::parse($data['check_out_date']));
            $villaTotal = $nights * (float) $accommodation->price_per_night;
            $package = empty($data['package_id']) ? null : Package::find($data['package_id']);
            $packageTotal = $package ? (float) $package->price : 0;

            // Add-ons the guest asked for at the desk. Prices are copied now, same as online bookings.
            $quantities = collect($data['amenities'] ?? [])->map(fn ($qty) => (int) $qty)->filter(fn ($qty) => $qty > 0);
            $amenities = Amenity::whereIn('amenity_id', $quantities->keys())->get()->keyBy('amenity_id');

            if ($amenities->count() !== $quantities->count()) {
                throw ValidationException::withMessages([
                    'amenities' => 'One of the amenities picked no longer exists. Reopen the form and try again.',
                ]);
            }

            $addOns = $quantities->map(fn (int $qty, $id) => [
                'amenity_id' => (int) $id,
                'quantity' => $qty,
                'unit_price' => (float) $amenities[$id]->price_per_use,
                'subtotal' => $qty * (float) $amenities[$id]->price_per_use,
            ])->values();

            $total = $villaTotal + $packageTotal + $addOns->sum('subtotal');

            $reservation = Reservation::create([
                'user_id' => $customer?->getKey(),
                'accommodation_id' => $accommodation->getKey(),
                'package_id' => $package?->getKey(),
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'rooms' => $data['rooms'],
                'adults' => $data['adults'],
                'children' => $data['children'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => ($data['email'] ?? null) ?: $customer?->email,
                'mobile_number' => $data['mobile_number'],
                'special_requests' => ($data['special_requests'] ?? null) ?: null,
                'payment_method' => $data['payment_method'],
                'villa_total' => $villaTotal,
                'package_price' => $packageTotal,
                'total_price' => $total,
                'status' => Reservation::STATUS_APPROVED,
                'source' => Reservation::SOURCE_WALK_IN,
                'approved_at' => now(),
            ]);

            foreach ($addOns as $addOn) {
                ReservationExperience::create(['reservation_id' => $reservation->getKey()] + $addOn);
            }

            $extras = $addOns
                ->map(fn ($addOn) => "{$addOn['quantity']}× {$amenities[$addOn['amenity_id']]->amenity_name}")
                ->when($package, fn ($list) => $list->prepend($package->package_name));
            $extras = $extras->isEmpty() ? '' : ' with '.$extras->implode(', ');

            $this->logger->record("Added walk-in reservation {$reservation->code} for {$name} ({$accommodation->accommodation_name}){$extras}");

            return $reservation;
        });
    }

    // Guest cancels from My reservations. Status is rechecked with a row lock.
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
