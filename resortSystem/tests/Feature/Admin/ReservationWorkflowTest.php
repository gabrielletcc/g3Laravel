<?php

namespace Tests\Feature\Admin;

use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\User;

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

    // A complete walk-in form, like the online booking's guest details.
    private function walkIn(array $overrides = []): array
    {
        return $overrides + [
            'first_name' => 'Carla',
            'last_name' => 'Ramos',
            'mobile_number' => '+63 917 123 4567',
            'check_in_date' => today()->toDateString(),
            'check_out_date' => today()->addDays(2)->toDateString(),
            'rooms' => 1,
            'adults' => 2,
            'children' => 0,
            'payment_method' => 'cash',
        ];
    }

    public function test_walk_in_is_saved_as_approved_with_the_right_total(): void
    {
        $villa = $this->accommodation(['price_per_night' => 8500]);

        $this->postJson(route('admin.reservations.store'), $this->walkIn([
            'accommodation_id' => $villa->getKey(),
            'children' => 1,
            'email' => 'carla@email.com',
            'special_requests' => 'Extra pillows',
        ]))->assertCreated()
            ->assertJsonPath('reservation.status', 'approved')
            ->assertJsonPath('reservation.party', '2 adults, 1 child · 1 room')
            ->assertJsonPath('reservation.payment', 'Cash')
            ->assertJsonPath('reservation.mobile', '+63 917 123 4567');

        $this->assertDatabaseHas('reservations', [
            'first_name' => 'Carla', 'last_name' => 'Ramos', 'source' => 'walk_in', 'total_price' => 17000,
            'adults' => 2, 'children' => 1, 'rooms' => 1, 'email' => 'carla@email.com',
            'mobile_number' => '+63 917 123 4567', 'special_requests' => 'Extra pillows', 'payment_method' => 'cash',
        ]);
    }

    public function test_walk_in_can_add_a_package_and_amenities_to_the_total(): void
    {
        $villa = $this->accommodation(['price_per_night' => 8500]);
        $spa = Amenity::create(['amenity_name' => 'Spa session', 'description' => 'Massage', 'price_per_use' => 2500]);
        $tour = Amenity::create(['amenity_name' => 'Island tour', 'description' => 'Boat', 'price_per_use' => 1000]);
        $package = Package::create(['package_name' => 'Honeymoon', 'description' => 'Dinner', 'price' => 4000, 'inclusions_details' => 'Dinner']);

        $this->get(route('admin.reservations'))->assertOk()->assertSee('Spa session')->assertSee('Honeymoon')->assertSee('GCash');

        $this->postJson(route('admin.reservations.store'), $this->walkIn([
            'accommodation_id' => $villa->getKey(),
            'package_id' => $package->getKey(),
            'amenities' => [$spa->getKey() => 2, $tour->getKey() => 0],
            'payment_method' => 'gcash',
        ]))->assertCreated()
            ->assertJsonPath('reservation.total', 26000)
            ->assertJsonPath('reservation.package', 'Honeymoon')
            ->assertJsonPath('reservation.amenities.0.name', 'Spa session')
            ->assertJsonCount(1, 'reservation.amenities');

        $reservation = Reservation::where('first_name', 'Carla')->firstOrFail();
        $this->assertEquals(17000, $reservation->villa_total);
        $this->assertEquals(4000, $reservation->package_price);
        $this->assertSame('gcash', $reservation->payment_method);
        $this->assertDatabaseHas('reservation_experiences', [
            'reservation_id' => $reservation->getKey(), 'amenity_id' => $spa->getKey(), 'quantity' => 2, 'subtotal' => 5000,
        ]);
        $this->assertDatabaseMissing('reservation_experiences', ['amenity_id' => $tour->getKey()]);

        $this->postJson(route('admin.reservations.store'), $this->walkIn([
            'first_name' => 'Ben',
            'check_in_date' => today()->addDays(5)->toDateString(),
            'check_out_date' => today()->addDays(6)->toDateString(),
            'accommodation_id' => $villa->getKey(),
            'amenities' => [99999 => 1],
        ]))->assertJsonValidationErrors('amenities');
    }

    public function test_walk_in_links_an_existing_customer(): void
    {
        $villa = $this->accommodation();
        $customer = User::factory()->create(['name' => 'Ana Reyes', 'email' => 'ana@email.com']);

        $this->postJson(route('admin.reservations.store'), $this->walkIn([
            'user_id' => $customer->getKey(),
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'accommodation_id' => $villa->getKey(),
        ]))->assertCreated();

        // no email typed: the customer's account email is used
        $this->assertDatabaseHas('reservations', ['user_id' => $customer->getKey(), 'email' => 'ana@email.com']);
    }

    public function test_walk_in_refuses_a_villa_too_small_for_the_group(): void
    {
        $villa = $this->accommodation(['capacity' => 2]);

        $this->postJson(route('admin.reservations.store'), $this->walkIn([
            'accommodation_id' => $villa->getKey(),
            'adults' => 2,
            'children' => 1,
        ]))->assertJsonValidationErrors('accommodation_id');

        $this->assertSame(0, Reservation::count());
    }

    public function test_walk_in_refuses_taken_dates_and_bad_input(): void
    {
        $villa = $this->accommodation();
        $this->reservation($villa, Reservation::STATUS_APPROVED, 0, 3);

        $this->postJson(route('admin.reservations.store'), $this->walkIn([
            'check_in_date' => today()->addDay()->toDateString(),
            'check_out_date' => today()->addDays(2)->toDateString(),
            'accommodation_id' => $villa->getKey(),
        ]))->assertJsonValidationErrors('accommodation_id');

        $this->postJson(route('admin.reservations.store'), [
            'first_name' => '',
            'mobile_number' => 'call me',
            'email' => 'not-an-email',
            'check_in_date' => today()->subDay()->toDateString(),
            'check_out_date' => today()->subDays(2)->toDateString(),
            'adults' => 0,
            'payment_method' => 'bitcoin',
        ])->assertJsonValidationErrors([
            'first_name', 'last_name', 'mobile_number', 'email', 'check_in_date', 'check_out_date',
            'rooms', 'adults', 'children', 'accommodation_id', 'payment_method',
        ]);
    }

    public function test_availability_only_lists_villas_that_fit_the_group_best_fit_first(): void
    {
        $small = $this->accommodation(['capacity' => 2]);
        $big = $this->accommodation(['capacity' => 8, 'price_per_night' => 20000]);
        $snug = $this->accommodation(['capacity' => 4, 'price_per_night' => 12000]);

        $ids = collect($this->getJson(route('admin.reservations.availability', [
            'check_in_date' => today()->addDay()->toDateString(),
            'check_out_date' => today()->addDays(2)->toDateString(),
            'guests' => 3,
        ]))->assertOk()->json('accommodations'))->pluck('id')->all();

        // the seeded villas are listed too; only compare the order of the ones made here
        $ours = array_values(array_intersect($ids, [$small->getKey(), $big->getKey(), $snug->getKey()]));
        $this->assertSame([$snug->getKey(), $big->getKey()], $ours);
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
