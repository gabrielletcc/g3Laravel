<?php

namespace Tests\Feature;

use App\Mail\PaymentReceived;
use App\Models\Accommodation;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

// Xendit payments: the page after paying, the webhook and the receipt email.
class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private Reservation $reservation;

    private Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.xendit.webhook_token' => 'test-token']);

        $villa = Accommodation::create([
            'accommodation_name' => 'Payment Test Villa',
            'description' => 'A villa for tests',
            'capacity' => 4,
            'price_per_night' => 8500,
            'availability_status' => Accommodation::STATUS_AVAILABLE,
        ]);

        $this->reservation = Reservation::create([
            'accommodation_id' => $villa->getKey(),
            'check_in_date' => today()->addDays(5),
            'check_out_date' => today()->addDays(7),
            'adults' => 2,
            'children' => 0,
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'maria@email.com',
            'payment_method' => 'gcash',
            'villa_total' => 17000,
            'total_price' => 17000,
            'status' => Reservation::STATUS_PENDING,
        ]);

        $this->payment = Payment::create([
            'reservation_id' => $this->reservation->getKey(),
            'xendit_reference' => 'reservation-'.$this->reservation->getKey().'-1',
            'amount' => 17000,
            'status' => 'unpaid',
        ]);
    }

    private function completePage(): \Illuminate\Testing\TestResponse
    {
        return $this->withSession(['last_reservation_id' => $this->reservation->getKey()])
            ->get(route('payment.complete', $this->reservation->getKey()));
    }

    public function test_return_page_waits_until_the_webhook_marks_it_paid(): void
    {
        $this->completePage()->assertOk()->assertSee('Confirming your payment');

        $this->payment->update(['status' => 'paid', 'paid_at' => now()]);

        $this->completePage()->assertOk()->assertSee('Payment received')->assertSee($this->reservation->reference);
    }

    public function test_return_page_is_hidden_from_other_visitors(): void
    {
        $this->get(route('payment.complete', $this->reservation->getKey()))->assertNotFound();
    }

    public function test_webhook_marks_the_payment_paid_and_emails_a_receipt_once(): void
    {
        Mail::fake();
        $body = ['data' => ['reference_id' => $this->payment->xendit_reference, 'status' => 'SUCCEEDED']];

        $this->postJson(route('webhooks.xendit'), $body, ['x-callback-token' => 'test-token'])->assertOk();
        $this->postJson(route('webhooks.xendit'), $body, ['x-callback-token' => 'test-token'])->assertOk();

        $this->assertSame('paid', $this->payment->fresh()->status);
        $this->assertTrue($this->reservation->isPaid());
        Mail::assertSent(PaymentReceived::class, 1);
    }

    public function test_webhook_rejects_a_wrong_token(): void
    {
        $body = ['data' => ['reference_id' => $this->payment->xendit_reference, 'status' => 'SUCCEEDED']];

        $this->postJson(route('webhooks.xendit'), $body, ['x-callback-token' => 'wrong'])->assertUnauthorized();

        $this->assertSame('unpaid', $this->payment->fresh()->status);
    }

    public function test_webhook_is_refused_when_no_token_is_configured(): void
    {
        config(['services.xendit.webhook_token' => null]);
        $body = ['data' => ['reference_id' => $this->payment->xendit_reference, 'status' => 'SUCCEEDED']];

        // no header at all used to match the empty setting
        $this->postJson(route('webhooks.xendit'), $body)->assertUnauthorized();
        $this->postJson(route('webhooks.xendit'), $body, ['x-callback-token' => ''])->assertUnauthorized();

        $this->assertSame('unpaid', $this->payment->fresh()->status);
    }

    public function test_receipt_email_renders(): void
    {
        $html = (new PaymentReceived($this->reservation, $this->payment))->render();

        $this->assertStringContainsString('Thank you, Maria', $html);
        $this->assertStringContainsString($this->reservation->reference, $html);
        $this->assertStringContainsString('Total paid', $html);
        $this->assertStringContainsString('17,000.00', $html);
    }
}
