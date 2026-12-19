<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * A few reservations around today so the dashboard has something to show:
 * pending ones to approve, an arrival today and a guest checking out
 * tomorrow. Skipped when there are already reservations besides these.
 */
class DemoReservationSeeder extends Seeder
{
    public function run(): void
    {
        $villas = Accommodation::orderBy('accommodation_id')->get();
        if ($villas->count() < 4 || Reservation::where('source', 'demo')->exists()) {
            return;
        }

        $customer = User::firstOrCreate(
            ['username' => 'maria.s'],
            ['name' => 'Maria Santos', 'email' => 'maria.s@email.com', 'role' => User::ROLE_CUSTOMER, 'password' => env('ADMIN_SEED_PASSWORD', 'password')],
        );

        $stays = [
            // [villa index, guest, email, check-in offset, nights, status]
            [0, 'Maria Santos', 'maria.s@email.com', 6, 2, Reservation::STATUS_PENDING, $customer],
            [1, 'Paolo Reyes', 'paolo.r@email.com', 9, 1, Reservation::STATUS_PENDING, null],
            [2, 'Angela Cruz', 'angela.c@email.com', 13, 3, Reservation::STATUS_PENDING, null],
            [3, 'Jose Dela Peña', 'jose.dp@email.com', 0, 2, Reservation::STATUS_APPROVED, null],
            [1, 'Bea Villanueva', 'bea.v@email.com', 3, 1, Reservation::STATUS_APPROVED, null],
            [2, 'Lia Mendoza', 'lia.m@email.com', -1, 2, Reservation::STATUS_CHECKED_IN, null],
        ];

        foreach ($stays as [$index, $guest, $email, $offset, $nights, $status, $user]) {
            $villa = $villas[$index];
            $total = $nights * (float) $villa->price_per_night;

            Reservation::create([
                'user_id' => $user?->getKey(),
                'accommodation_id' => $villa->getKey(),
                'check_in_date' => today()->addDays($offset),
                'check_out_date' => today()->addDays($offset + $nights),
                'first_name' => str($guest)->before(' '),
                'last_name' => str($guest)->after(' '),
                'email' => $email,
                'adults' => 2,
                'villa_total' => $total,
                'total_price' => $total,
                'status' => $status,
                'source' => 'demo',
                'approved_at' => $status !== Reservation::STATUS_PENDING ? now()->subDay() : null,
                'checked_in_at' => $status === Reservation::STATUS_CHECKED_IN ? now()->subDay() : null,
            ]);

            if ($status === Reservation::STATUS_CHECKED_IN) {
                $villa->update(['availability_status' => Accommodation::STATUS_OCCUPIED]);
            }
        }
    }
}
