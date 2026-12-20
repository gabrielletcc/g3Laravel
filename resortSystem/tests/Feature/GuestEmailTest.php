<?php

namespace Tests\Feature;

use App\Mail\ReservationApproved;
use App\Mail\ReservationDeclined;
use App\Mail\ReservationReceived;
use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

// Reservation emails to guests.
class GuestEmailTest extends TestCase
{
    use RefreshDatabase;

    private Accommodation $villa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->villa = Accommodation::create([
            'accommodation_name' => 'Test Email Villa',
            'description' => 'A villa for tests',
            'capacity' => 4,
            'price_per_night' => 8500,
            'availability_status' => Accommodation::STATUS_AVAILABLE,
        ]);
    }

    private function pending(): Reservation
    {
        return Reservation::create([
            'accommodation_id' => $this->villa->getKey(),
            'check_in_date' => today()->addDays(5),
            'check_out_date' => today()->addDays(7),
            'adults' => 2,
            'children' => 0,
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'maria@email.com',
            'total_price' => 17000,
            'status' => Reservation::STATUS_PENDING,
        ]);
    }

    private function bookOnline(): \Illuminate\Testing\TestResponse
    {
        return $this->withSession(['booking' => [
            'check_in_date' => today()->addDays(10)->toDateString(),
            'check_out_date' => today()->addDays(12)->toDateString(),
            'rooms' => 1,
            'adults' => 2,
            'children' => 0,
            'accommodation_id' => $this->villa->getKey(),
        ]])->post(route('booking.confirm'), [
            'first_name' => 'Tom',
            'last_name' => 'Blyth',
            'email' => 'tom@email.com',
            'mobile_number' => '+63 917 555 0101',
            'payment_method' => 'gcash',
            'terms' => '1',
        ]);
    }

    public function test_booking_online_emails_the_guest_a_confirmation(): void
    {
        Mail::fake();

        $this->bookOnline()->assertRedirect();

        $reservation = Reservation::latest('reservation_id')->firstOrFail();
        Mail::assertSent(ReservationReceived::class, function (ReservationReceived $mail) use ($reservation) {
            return $mail->hasTo('tom@email.com')
                && $mail->reservation->is($reservation)
                && $mail->hasSubject("We've received your reservation {$reservation->reference}");
        });
    }

    public function test_approving_and_declining_email_the_guest(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->employee()->create());

        $approved = $this->pending();
        $this->patchJson(route('admin.reservations.approve', $approved), ['note' => 'Early check-in is available.'])->assertOk();
        Mail::assertSent(ReservationApproved::class, fn ($mail) => $mail->hasTo('maria@email.com') && $mail->reservation->is($approved));

        $declined = Reservation::create($approved->only([
            'accommodation_id', 'adults', 'children', 'first_name', 'last_name', 'email', 'total_price',
        ]) + ['check_in_date' => today()->addDays(20), 'check_out_date' => today()->addDays(22), 'status' => 'pending']);
        $this->patchJson(route('admin.reservations.decline', $declined), [
            'reason' => 'Dates no longer available',
            'message' => 'Try the week after.',
        ])->assertOk();
        Mail::assertSent(ReservationDeclined::class, fn ($mail) => $mail->hasTo('maria@email.com') && $mail->reservation->is($declined));
    }

    public function test_refused_actions_and_walk_ins_send_nothing(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->employee()->create());

        $reservation = $this->pending();
        $this->patchJson(route('admin.reservations.decline', $reservation), ['reason' => ''])->assertUnprocessable();

        $this->postJson(route('admin.reservations.store'), [
            'first_name' => 'Walk In',
            'last_name' => 'Guest',
            'mobile_number' => '09171234567',
            'rooms' => 1,
            'adults' => 1,
            'children' => 0,
            'payment_method' => 'cash',
            'check_in_date' => today()->toDateString(),
            'check_out_date' => today()->addDay()->toDateString(),
            'accommodation_id' => $this->villa->getKey(),
        ])->assertCreated();

        Mail::assertNothingSent();
    }

    public function test_a_mail_failure_does_not_lose_the_booking(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));

        $this->bookOnline()->assertRedirect();

        $this->assertSame(1, Reservation::count());
    }

    public function test_emails_render_with_the_stay_details(): void
    {
        $reservation = $this->pending();
        $reservation->update(['status' => 'declined', 'decline_reason' => 'Dates no longer available', 'staff_note' => 'Try the week after.']);

        (new ReservationReceived($reservation))->assertSeeInHtml('CDL-')->assertSeeInHtml('Test Email Villa')->assertSeeInHtml('17,000');
        (new ReservationApproved($reservation))->assertSeeInHtml('Your stay is confirmed');
        (new ReservationDeclined($reservation))->assertSeeInHtml('Dates no longer available')->assertSeeInHtml('Try the week after.');
    }
}
