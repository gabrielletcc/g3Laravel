<?php

namespace Tests\Feature\Customer;

use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

// Online booking only offers villas that are free on the chosen dates.
class BookingAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private Accommodation $booked;

    private Accommodation $free;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        // start from just these test villas
        DB::table('accommodations')->delete();

        $this->booked = $this->villa('Taken Villa');
        $this->free = $this->villa('Open Villa');

        // approved stay on nights 3 and 4
        $this->stay($this->booked, Reservation::STATUS_APPROVED, 3, 5);
    }

    private function villa(string $name): Accommodation
    {
        return Accommodation::create([
            'accommodation_name' => $name,
            'description' => 'Test villa',
            'capacity' => 4,
            'price_per_night' => 8000,
            'availability_status' => Accommodation::STATUS_AVAILABLE,
        ]);
    }

    private function stay(Accommodation $villa, string $status, int $from, int $to): Reservation
    {
        return Reservation::create([
            'accommodation_id' => $villa->getKey(),
            'check_in_date' => today()->addDays($from),
            'check_out_date' => today()->addDays($to),
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'maria@email.com',
            'total_price' => 16000,
            'status' => $status,
        ]);
    }

    private function search(int $from, int $to)
    {
        return $this->get(route('booking.villas', [
            'check_in_date' => today()->addDays($from)->toDateString(),
            'check_out_date' => today()->addDays($to)->toDateString(),
            'rooms' => 1,
            'adults' => 2,
            'children' => 0,
        ]));
    }

    private function confirm(array $extra = [])
    {
        return $this->post(route('booking.confirm'), $extra + [
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'email' => 'ana@email.com',
            'mobile_number' => '09171234567',
            'payment_method' => 'bank_transfer',
            'terms' => '1',
        ]);
    }

    public function test_villas_booked_on_the_dates_are_not_listed(): void
    {
        $this->search(4, 6)->assertOk()
            ->assertSee('Open Villa')
            ->assertDontSee('Taken Villa')
            ->assertSee('1 of 2 villas available');

        // back-to-back: checking in the day the other stay checks out is fine
        $this->search(5, 7)->assertOk()->assertSee('Taken Villa');
    }

    public function test_pending_requests_do_not_hide_a_villa(): void
    {
        $this->stay($this->free, Reservation::STATUS_PENDING, 4, 6);

        $this->search(4, 6)->assertOk()->assertSee('Open Villa');
    }

    public function test_says_when_every_fitting_villa_is_booked(): void
    {
        $this->stay($this->free, Reservation::STATUS_CHECKED_IN, 3, 5);

        $this->search(3, 4)->assertOk()->assertSee('is booked on these dates');
    }

    public function test_a_booked_villa_cannot_be_selected(): void
    {
        $this->search(3, 4);

        $this->post(route('booking.select-villa'), ['accommodation_id' => $this->booked->getKey()])
            ->assertSessionHasErrors('accommodation_id');

        $this->assertArrayNotHasKey('accommodation_id', session('booking'));
    }

    public function test_a_villa_picked_earlier_is_dropped_when_new_dates_clash(): void
    {
        $this->search(6, 8);
        $this->post(route('booking.select-villa'), ['accommodation_id' => $this->booked->getKey()])->assertSessionHasNoErrors();

        $this->search(3, 4);

        $this->assertArrayNotHasKey('accommodation_id', session('booking'));
    }

    public function test_confirm_refuses_a_villa_booked_in_the_meantime(): void
    {
        $this->search(6, 8);
        $this->post(route('booking.select-villa'), ['accommodation_id' => $this->free->getKey()]);

        // someone else's stay on the same nights is approved before this guest confirms
        $this->stay($this->free, Reservation::STATUS_APPROVED, 6, 8);

        $this->confirm()
            ->assertRedirect(route('booking.villas'))
            ->assertSessionHasErrors('accommodation_id');

        $this->assertDatabaseMissing('reservations', ['first_name' => 'Ana']);
        $this->assertArrayNotHasKey('accommodation_id', session('booking'));
    }

    public function test_confirm_still_works_for_a_free_villa(): void
    {
        $this->search(6, 8);
        $this->post(route('booking.select-villa'), ['accommodation_id' => $this->free->getKey()]);

        $this->confirm()->assertRedirect();

        $this->assertDatabaseHas('reservations', ['first_name' => 'Ana', 'accommodation_id' => $this->free->getKey(), 'status' => 'pending']);
    }

    public function test_create_account_makes_a_new_account_for_a_new_email(): void
    {
        $this->search(6, 8);
        $this->post(route('booking.select-villa'), ['accommodation_id' => $this->free->getKey()]);

        $this->confirm(['create_account' => '1'])->assertRedirect();

        $user = User::where('email', 'ana@email.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertDatabaseHas('reservations', ['first_name' => 'Ana', 'user_id' => $user->getKey()]);
    }

    public function test_create_account_does_not_attach_the_booking_to_someone_elses_account(): void
    {
        $owner = User::factory()->create(['email' => 'ana@email.com']);

        $this->search(6, 8);
        $this->post(route('booking.select-villa'), ['accommodation_id' => $this->free->getKey()]);

        $this->confirm(['create_account' => '1'])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('reservations', ['first_name' => 'Ana']);
        $this->assertSame(0, $owner->reservations()->count());
        // the booking is still in progress, so they can sign in or untick the box
        $this->assertArrayHasKey('accommodation_id', session('booking'));
    }
}
