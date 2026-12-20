<?php

namespace App\Http\Controllers;

use App\Mail\PaymentReceived;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

// Xendit payments: start() -> Xendit page -> complete() return page.
// Only webhook() marks a payment as paid.
class PaymentController extends Controller
{
    public function start($id)
    {
        $reservation = Reservation::findOrFail($id);

        $isJustBooked = (int) session('last_reservation_id') === (int) $reservation->reservation_id;
        $isOwner = Auth::check() && (int) $reservation->user_id === (int) Auth::id();
        abort_unless($isJustBooked || $isOwner, 404);

        if ($reservation->isPaid()) {
            return redirect()->route('payment.complete', $reservation->reservation_id);
        }

        $reference = 'reservation-' . $reservation->reservation_id . '-' . time();

        $customer = [
            'reference_id'      => 'guest-' . $reservation->reservation_id,
            'type'              => 'INDIVIDUAL',
            'individual_detail' => [
                'given_names' => $reservation->first_name ?: 'Guest',
                'surname'     => $reservation->last_name ?: 'Guest',
            ],
        ];
        if ($reservation->guest_email) {
            $customer['email'] = $reservation->guest_email;
        }

        $response = Http::withBasicAuth(config('services.xendit.secret_key'), '')
            ->post('https://api.xendit.co/sessions', [
                'reference_id'       => $reference,
                'session_type'       => 'PAY',
                'mode'               => 'PAYMENT_LINK',
                'amount'             => (float) $reservation->total_price,
                'currency'           => 'PHP',
                'country'            => 'PH',
                'customer'           => $customer,
                'success_return_url' => route('payment.complete', $reservation->reservation_id),
                'cancel_return_url'  => route('booking.confirmation', $reservation->reservation_id),
            ]);

        if ($response->failed()) {
            Log::error('Xendit session failed', [
                'status' => $response->status(),
                'body'   => $response->json(),
            ]);
            return redirect()
                ->route('booking.confirmation', $reservation->reservation_id)
                ->with('error', 'We couldn\'t start your payment. Please try again.');
        }

        Payment::create([
            'reservation_id'    => $reservation->reservation_id,
            'xendit_reference'  => $reference,
            'xendit_session_id' => $response->json('payment_session_id'),
            'amount'            => $reservation->total_price,
            'status'            => 'unpaid',
        ]);

        return redirect()->away($response->json('payment_link_url'));
    }

    public function complete($id)
    {
        $reservation = Reservation::with('accommodation')->findOrFail($id);

        $isJustBooked = (int) session('last_reservation_id') === (int) $reservation->reservation_id;
        $isOwner = Auth::check() && (int) $reservation->user_id === (int) Auth::id();
        abort_unless($isJustBooked || $isOwner, 404);

        return view('customer.booking.payment-complete', [
            'reservation' => $reservation,
            'isPaid'      => $reservation->isPaid(),
        ]);
    }

    public function webhook(Request $request)
    {
        // check it's really from Xendit. With no token configured, an empty header
        // would match the empty setting, so refuse everything until one is set.
        $token = (string) config('services.xendit.webhook_token');
        if ($token === '' || ! hash_equals($token, (string) $request->header('x-callback-token'))) {
            return response('Unauthorized', 401);
        }

        $payload = $request->all();
        Log::info('XENDIT WEBHOOK', $payload);

        $reference = data_get($payload, 'data.reference_id') ?? data_get($payload, 'reference_id');
        $status    = strtoupper((string) (data_get($payload, 'data.status') ?? data_get($payload, 'status')));

        $payment = Payment::where('xendit_reference', $reference)->first();

        if ($payment && in_array($status, ['COMPLETED', 'PAID', 'SUCCEEDED'])) {
            if ($payment->status !== 'paid') {
                $payment->update(['status' => 'paid', 'paid_at' => now()]);

                // send receipt once, mail errors shouldn't fail the webhook
                try {
                    $reservation = Reservation::find($payment->reservation_id);
                    if ($reservation && $reservation->guest_email) {
                        Mail::to($reservation->guest_email)->send(new PaymentReceived($reservation, $payment));
                    }
                } catch (\Throwable $e) {
                    Log::error('Payment receipt email failed', ['error' => $e->getMessage()]);
                }
            }
        } elseif ($payment && in_array($status, ['FAILED', 'EXPIRED', 'CANCELED', 'CANCELLED'])) {
            if ($payment->status === 'unpaid') {
                $payment->update(['status' => 'failed']);
            }
        }

        return response('OK', 200);
    }
}