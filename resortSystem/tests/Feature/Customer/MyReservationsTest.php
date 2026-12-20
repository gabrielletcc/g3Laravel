<?php

namespace Tests\Feature\Customer;

use App\Models\Accommodation;
use App\Models\Log;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// My reservations page and booking while signed in.
class MyReservationsTest extends TestCase
{
    use RefreshDatabase;

    private User $guest;
    private Accommodation $villa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->guest = User::factory()->create(['name' => 'Tom Blyth', 'email' => 'tom@email.com']);
        $this->villa = Accommodation::create([
            'accommodation_name' => 'Test Garden Villa',
            'description' => 'A villa for tests',
            'capacity' => 4,
            'price_per_night' => 8500,
            'availability_status' => Accommodation::STATUS_AVAILABLE,
        ]);
    }

    private function booking(?User $owner, string $status = Reservation::STATUS_PENDING, int $offset = 5): Reservation
    {
        return Reservation::create([
            'user_id' => $owner?->getKey(),
            'accommodation_id' => $this->villa->getKey(),
            'check_in_date' => today()->addDays($offset),
            'check_out_date' => today()->addDays($offset + 2),
            'adults' => 2,
            'children' => 0,
            'first_name' => 'Tom',
            'last_name' => 'Blyth',
            'email' => 'tom@email.com',
            'mobile_number' => '+63 917 555 0101',
            'total_price' => 17000,
            'status' => $status,
        ]);
    }

    public function test_guests_must_sign_in_to_see_their_reservations(): void
    {
        $this->get(route('account.reservations.index'))->assertRedirect(route('login'));
    }

    public function test_staff_cannot_open_the_customer_reservations_page(): void
    {
        $this->actingAs(User::factory()->employee()->create())
            ->get(route('account.reservations.index'))
            ->assertForbidden();
    }

    public function test_customers_see_only_their_own_reservations(): void
    {
        $mine = $this->booking($this->guest);
        $past = $this->booking($this->guest, Reservation::STATUS_CHECKED_OUT, -10);
        $theirs = $this->booking(User::factory()->create());

        $this->actingAs($this->guest)
            ->get(route('account.reservations.index'))
            ->assertOk()
            ->assertSee('CDL-'.str_pad($mine->getKey(), 6, '0', STR_PAD_LEFT))
            ->assertSee('CDL-'.str_pad($past->getKey(), 6, '0', STR_PAD_LEFT))
            ->assertSee('Past &amp; cancelled', false)
            ->assertDontSee('CDL-'.str_pad($theirs->getKey(), 6, '0', STR_PAD_LEFT));
    }

    public function test_someone_elses_reservation_answers_not_found(): void
    {
        $theirs = $this->booking(User::factory()->create());

        $this->actingAs($this->guest)->get(route('account.reservations.show', $theirs))->assertNotFound();
        $this->actingAs($this->guest)->patch(route('account.reservations.cancel', $theirs))->assertNotFound();

        $this->assertSame(Reservation::STATUS_PENDING, $theirs->fresh()->status);
    }

    public function test_customers_can_cancel_an_upcoming_stay(): void
    {
        $reservation = $this->booking($this->guest, Reservation::STATUS_APPROVED);

        $this->actingAs($this->guest)
            ->get(route('account.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('Cancel reservation');

        $this->patch(route('account.reservations.cancel', $reservation))
            ->assertRedirect(route('account.reservations.show', $reservation))
            ->assertSessionHas('status');

        $reservation->refresh();
        $this->assertSame(Reservation::STATUS_CANCELLED, $reservation->status);
        $this->assertNotNull($reservation->cancelled_at);
        $this->assertTrue(Log::where('action', "Guest cancelled reservation {$reservation->code}")->exists());
    }

    public function test_stays_that_have_started_or_finished_cannot_be_cancelled(): void
    {
        $checkedIn = $this->booking($this->guest, Reservation::STATUS_CHECKED_IN, 0);
        $startsToday = $this->booking($this->guest, Reservation::STATUS_APPROVED, 0);

        $this->actingAs($this->guest);

        $this->get(route('account.reservations.show', $checkedIn))->assertOk()->assertDontSee('Cancel reservation');
        $this->patch(route('account.reservations.cancel', $checkedIn))->assertForbidden();
        $this->patch(route('account.reservations.cancel', $startsToday))->assertForbidden();

        $this->assertSame(Reservation::STATUS_CHECKED_IN, $checkedIn->fresh()->status);
        $this->assertSame(Reservation::STATUS_APPROVED, $startsToday->fresh()->status);
    }

    public function test_header_shows_account_links_when_signed_in(): void
    {
        $this->get(route('home'))->assertSee('Sign in')->assertDontSee('My reservations');

        $this->actingAs($this->guest)
            ->get(route('home'))
            ->assertSee('My reservations')
            ->assertSee('Sign out');
    }

    public function test_guest_details_are_prefilled_and_the_booking_is_linked_to_the_account(): void
    {
        $this->booking($this->guest, Reservation::STATUS_CHECKED_OUT, -30);

        $session = ['booking' => [
            'check_in_date' => today()->addDays(10)->toDateString(),
            'check_out_date' => today()->addDays(12)->toDateString(),
            'rooms' => 1,
            'adults' => 2,
            'children' => 0,
            'accommodation_id' => $this->villa->getKey(),
        ]];

        $this->actingAs($this->guest)
            ->withSession($session)
            ->get(route('booking.guest-details'))
            ->assertOk()
            ->assertSee('value="Tom"', false)
            ->assertSee('value="Blyth"', false)
            ->assertSee('value="tom@email.com"', false)
            ->assertSee('value="+63 917 555 0101"', false)
            ->assertDontSee('name="create_account"', false);

        $this->post(route('booking.confirm'), [
            'first_name' => 'Tom',
            'last_name' => 'Blyth',
            'email' => 'tom@email.com',
            'mobile_number' => '+63 917 555 0101',
            'payment_method' => 'gcash',
            'terms' => '1',
        ])->assertRedirect();

        $this->assertSame(2, $this->guest->reservations()->count());
    }

    public function test_sign_in_from_guest_details_returns_to_the_booking(): void
    {
        $this->get(route('booking.sign-in'))->assertRedirect(route('login'));

        User::factory()->create(['username' => 'tom2', 'password' => 'secret123']);

        $this->post(route('login.attempt'), ['login' => 'tom2', 'password' => 'secret123'])
            ->assertRedirect(route('booking.sign-in'));

        $this->get(route('booking.sign-in'))->assertRedirect(route('booking.guest-details'));
    }
}
