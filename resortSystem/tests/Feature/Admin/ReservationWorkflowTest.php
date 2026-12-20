<?php

namespace Tests\Feature\Admin;

use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Reservation;

// Reservation status changes, double booking and walk-ins.
class ReservationWorkflowTest extends AdminTestCase
{
    public function test_pages_list_reservations(): void
    {
        $this->reservation($this->accommodation(), Reservation::STATUS_PENDING);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Maria Santos');
        $this->get(route('admin.reservations'))->assertOk()->assertSee('RES-');
    }

    public function test_approving_sets_status_and_writes_a_log(): void
    {
        $reservation = $this->reservation($this->accommodation(), Reservation::STATUS_PENDING);

        $this->patchJson(route('admin.reservations.approve', $reservation), ['note' => 'Early check-in is available.'])
            ->assertOk()
            ->assertJsonPath('reservation.status', 'approved')
            ->assertJsonPath('pending_count', 0);

        $reservation->refresh();
        $this->assertSame('approved', $reservation->status);
        $this->assertNotNull($reservation->approved_at);
        $this->assertDatabaseHas('logs', ['user_id' => $this->admin->user_id, 'action' => "Approved reservation {$reservation->code} ({$reservation->accommodation->accommodation_name})"]);
    }

    public function test_approving_overlapping_dates_is_blocked(): void
    {
        $villa = $this->accommodation();
        $booked = $this->reservation($villa, Reservation::STATUS_APPROVED, 5, 2);
        $pending = $this->reservation($villa, Reservation::STATUS_PENDING, 6, 2);

        $this->patchJson(route('admin.reservations.approve', $pending))
            ->assertStatus(409)
            ->assertJsonPath('conflict', true)
            ->assertJsonFragment(['message' => "{$villa->accommodation_name} is already booked on ".today()->addDays(6)->format('M j')." by {$booked->code} (approved). Approving this would double-book it."]);

        $this->assertSame('pending', $pending->fresh()->status);
    }

    public function test_back_to_back_stays_do_not_conflict(): void
    {
        $villa = $this->accommodation();
        $this->reservation($villa, Reservation::STATUS_APPROVED, 5, 2);
        $next = $this->reservation($villa, Reservation::STATUS_PENDING, 7, 2);

        $this->patchJson(route('admin.reservations.approve', $next))->assertOk();
    }

    public function test_undo_returns_an_approval_to_pending(): void
    {
        $reservation = $this->reservation($this->accommodation(), Reservation::STATUS_APPROVED);

        $this->patchJson(route('admin.reservations.undo-approval', $reservation))->assertOk();
        $this->assertSame('pending', $reservation->fresh()->status);
    }

    public function test_declining_requires_a_listed_reason(): void
    {
        $reservation = $this->reservation($this->accommodation(), Reservation::STATUS_PENDING);

        $this->patchJson(route('admin.reservations.decline', $reservation), ['reason' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['reason' => 'Choose a reason so the guest knows why.']);

        $this->patchJson(route('admin.reservations.decline', $reservation), ['reason' => 'Made up'])
            ->assertJsonValidationErrors('reason');

        $this->patchJson(route('admin.reservations.decline', $reservation), [
            'reason' => 'Dates no longer available',
            'message' => 'Please try other dates.',
        ])->assertOk();

        $this->assertSame('declined', $reservation->fresh()->status);
        $this->assertSame('Dates no longer available', $reservation->fresh()->decline_reason);
    }

    public function test_check_in_and_check_out_update_the_accommodation(): void
    {
        $villa = $this->accommodation();
        $reservation = $this->reservation($villa, Reservation::STATUS_APPROVED, 0);

        $this->patchJson(route('admin.reservations.check-in', $reservation), ['paid' => true])->assertOk();
        $this->assertSame('checked_in', $reservation->fresh()->status);
        $this->assertSame(Accommodation::STATUS_OCCUPIED, $villa->fresh()->availability_status);

        $this->patchJson(route('admin.reservations.check-out', $reservation), ['after' => 'maintenance'])->assertOk();
        $this->assertSame('checked_out', $reservation->fresh()->status);
        $this->assertSame(Accommodation::STATUS_MAINTENANCE, $villa->fresh()->availability_status);
    }

    public function test_steps_out_of_order_are_refused(): void
    {
        $reservation = $this->reservation($this->accommodation(), Reservation::STATUS_PENDING);

        $this->patchJson(route('admin.reservations.check-in', $reservation))->assertJsonValidationErrors('status');
        $this->patchJson(route('admin.reservations.check-out', $reservation), ['after' => 'available'])->assertJsonValidationErrors('status');
        $this->assertSame('pending', $reservation->fresh()->status);
    }

    public function test_walk_in_is_saved_as_approved_with_the_right_total(): void
    {
        $villa = $this->accommodation(['price_per_night' => 8500]);

        $this->postJson(route('admin.reservations.store'), [
            'guest_name' => 'Carla Ramos',
            'check_in_date' => today()->toDateString(),
            'check_out_date' => today()->addDays(2)->toDateString(),
            'accommodation_id' => $villa->getKey(),
        ])->assertCreated()->assertJsonPath('reservation.status', 'approved');

        $this->assertDatabaseHas('reservations', [
            'first_name' => 'Carla', 'last_name' => 'Ramos', 'source' => 'walk_in', 'total_price' => 17000,
        ]);
    }

    public function test_walk_in_can_add_amenities_to_the_total(): void
    {
        $villa = $this->accommodation(['price_per_night' => 8500]);
        $spa = Amenity::create(['amenity_name' => 'Spa session', 'description' => 'Massage', 'price_per_use' => 2500]);
        $tour = Amenity::create(['amenity_name' => 'Island tour', 'description' => 'Boat', 'price_per_use' => 1000]);

        $this->get(route('admin.reservations'))->assertOk()->assertSee('Spa session');

        $this->postJson(route('admin.reservations.store'), [
            'guest_name' => 'Carla Ramos',
            'check_in_date' => today()->toDateString(),
            'check_out_date' => today()->addDays(2)->toDateString(),
            'accommodation_id' => $villa->getKey(),
            'amenities' => [$spa->getKey() => 2, $tour->getKey() => 0],
        ])->assertCreated()
            ->assertJsonPath('reservation.total', 22000)
            ->assertJsonPath('reservation.amenities.0.name', 'Spa session')
            ->assertJsonCount(1, 'reservation.amenities');

        $reservation = Reservation::where('first_name', 'Carla')->firstOrFail();
        $this->assertEquals(17000, $reservation->villa_total);
        $this->assertDatabaseHas('reservation_experiences', [
            'reservation_id' => $reservation->getKey(), 'amenity_id' => $spa->getKey(), 'quantity' => 2, 'subtotal' => 5000,
        ]);
        $this->assertDatabaseMissing('reservation_experiences', ['amenity_id' => $tour->getKey()]);

        $this->postJson(route('admin.reservations.store'), [
            'guest_name' => 'Ben Cruz',
            'check_in_date' => today()->addDays(5)->toDateString(),
            'check_out_date' => today()->addDays(6)->toDateString(),
            'accommodation_id' => $villa->getKey(),
            'amenities' => [99999 => 1],
        ])->assertJsonValidationErrors('amenities');
    }

    public function test_walk_in_refuses_taken_dates_and_bad_input(): void
    {
        $villa = $this->accommodation();
        $this->reservation($villa, Reservation::STATUS_APPROVED, 0, 3);

        $this->postJson(route('admin.reservations.store'), [
            'guest_name' => 'Carla Ramos',
            'check_in_date' => today()->addDay()->toDateString(),
            'check_out_date' => today()->addDays(2)->toDateString(),
            'accommodation_id' => $villa->getKey(),
        ])->assertJsonValidationErrors('accommodation_id');

        $this->postJson(route('admin.reservations.store'), [
            'guest_name' => '',
            'check_in_date' => today()->subDay()->toDateString(),
            'check_out_date' => today()->subDays(2)->toDateString(),
        ])->assertJsonValidationErrors(['guest_name', 'check_in_date', 'check_out_date', 'accommodation_id']);
    }

    public function test_availability_lists_only_free_bookable_accommodations(): void
    {
        $booked = $this->accommodation();
        $closed = $this->accommodation(['availability_status' => Accommodation::STATUS_MAINTENANCE]);
        $free = $this->accommodation();
        $this->reservation($booked, Reservation::STATUS_APPROVED, 1, 2);

        $ids = collect($this->getJson(route('admin.reservations.availability', [
            'check_in_date' => today()->addDay()->toDateString(),
            'check_out_date' => today()->addDays(2)->toDateString(),
        ]))->assertOk()->json('accommodations'))->pluck('id');

        $this->assertTrue($ids->contains($free->getKey()));
        $this->assertFalse($ids->contains($booked->getKey()));
        $this->assertFalse($ids->contains($closed->getKey()));
    }
}
