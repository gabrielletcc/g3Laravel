<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function start($id)
    {
        $reservation = Reservation::findOrFail($id);

        $isJustBooked = (int) session('last_reservation_id') === (int) $reservation->reservation_id;
        $isOwner = Auth::check() && (int) $reservation->user_id === (int) Auth::id();
        abort_unless($isJustBooked || $isOwner, 404);

        abort_if($reservation->isPaid(), 400, 'Already paid');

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
                'success_return_url' => route('booking.confirmation', $reservation->reservation_id),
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

    public function webhook(Request $request)
    {
        // Verify the request really came from Xendit
        if (! hash_equals(
            (string) config('services.xendit.webhook_token'),
            (string) $request->header('x-callback-token')
        )) {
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
            }
        } elseif ($payment && in_array($status, ['FAILED', 'EXPIRED', 'CANCELED', 'CANCELLED'])) {
            if ($payment->status === 'unpaid') {
                $payment->update(['status' => 'failed']);
            }
        }

        return response('OK', 200);
    }
}