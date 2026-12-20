<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\ReservationExperience;
use App\Models\User;
use App\Services\GuestMailer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Guest booking flow (/book-with-us):
// search -> villas -> experiences -> guest details -> confirm -> confirmation.
// Booking is kept in session('booking') until confirm() saves it.
class BookingController extends Controller
{
    // key => [label, description]
    public const PAYMENT_METHODS = [
        'card' => ['Credit/debit card', 'VISA, Mastercard'],
        'gcash' => ['GCash', 'Pay with your GCash wallet'],
        'maya' => ['Maya', 'Pay with your Maya wallet'],
        'bank_transfer' => ['Bank Transfer', 'Reservation held until payment is verified'],
    ];

    // ?villa=ID from "Book this villa", saved for the next step
    public function search(Request $request)
    {
        if ($request->filled('villa')) {
            $villa = Accommodation::find($request->input('villa'));
            if ($villa) {
                session(['preferred_villa' => $villa->accommodation_id]);
            }
        }

        $booking = session('booking', []);

        return view('customer.booking.search', compact('booking'));
    }

    public function villas(Request $request)
    {
        if ($request->has('check_in_date')) {
            $validated = $request->validate([
                'check_in_date' => 'required|date|after_or_equal:today',
                'check_out_date' => 'required|date|after:check_in_date',
                'rooms' => 'required|integer|min:1|max:10',
                'adults' => 'required|integer|min:1|max:20',
                'children' => 'required|integer|min:0|max:10',
            ]);

            $booking = array_merge(session('booking', []), $validated);

            if (session()->has('preferred_villa')) {
                $booking['accommodation_id'] = session()->pull('preferred_villa');
            }

            // drop the villa if the group no longer fits or it's booked on the new dates
            if (isset($booking['accommodation_id'])) {
                $villa = Accommodation::find($booking['accommodation_id']);
                if (! $villa
                    || $villa->capacity < $booking['adults'] + $booking['children']
                    || ! $this->isFree($villa, $booking)) {
                    unset($booking['accommodation_id']);
                }
            }

            session(['booking' => $booking]);
        }

        $booking = session('booking');
        if (! $booking) {
            return redirect()->route('booking.search');
        }

        $guests = $booking['adults'] + $booking['children'];
        $nights = $this->nights($booking);
        $sort = $request->input('sort', 'recommended');
        if (! in_array($sort, ['recommended', 'price', 'capacity'], true)) {
            $sort = 'recommended';
        }

        $totalVillas = Accommodation::bookable()->count();

        // villas that fit the group, then only those not already booked on these dates
        $fitting = Accommodation::bookable()->where('capacity', '>=', $guests)->count();

        $villas = Accommodation::query()
            ->freeBetween($booking['check_in_date'], $booking['check_out_date'])
            ->where('capacity', '>=', $guests)
            ->when($sort === 'recommended', function ($query) use ($guests) {
                // best fit: group meets the villa's minimum, then the snuggest, then the cheapest
                $query->orderByRaw('CASE WHEN min_guests <= ? THEN 0 ELSE 1 END', [$guests])
                    ->orderBy('capacity')
                    ->orderBy('price_per_night');
            })
            ->when($sort === 'price', function ($query) {
                $query->orderBy('price_per_night');
            })
            ->when($sort === 'capacity', function ($query) {
                $query->orderByDesc('capacity');
            })
            ->orderBy('accommodation_id')
            ->get();

        $selected = $villas->firstWhere('accommodation_id', $booking['accommodation_id'] ?? null);

        // top pick for the current sort, offered in the footer until a villa is chosen
        $recommended = $villas->first();

        return view('customer.booking.choose-villa', compact('booking', 'villas', 'totalVillas', 'fitting', 'guests', 'nights', 'sort', 'selected', 'recommended'));
    }

    public function selectVilla(Request $request)
    {
        $booking = session('booking');
        if (! $booking) {
            return redirect()->route('booking.search');
        }

        $validated = $request->validate([
            'accommodation_id' => 'required|integer|exists:accommodations,accommodation_id',
        ]);

        $villa = Accommodation::findOrFail($validated['accommodation_id']);
        if ($villa->capacity < $booking['adults'] + $booking['children']) {
            return back()->withErrors(['accommodation_id' => 'This villa does not fit your group.']);
        }

        if (! $this->isFree($villa, $booking)) {
            return back()->withErrors(['accommodation_id' => "{$villa->accommodation_name} is already booked for these dates. Please choose another villa or change your dates."]);
        }

        $booking['accommodation_id'] = $villa->accommodation_id;
        session(['booking' => $booking]);

        return redirect()->route('booking.villas', ['sort' => $request->input('sort', 'recommended')]);
    }

    public function experiences()
    {
        $booking = session('booking');
        if (! $booking || empty($booking['accommodation_id'])) {
            return redirect()->route('booking.villas');
        }

        $summary = $this->buildSummary($booking);
        $packages = Package::orderBy('package_id')->get();
        $experiences = Amenity::orderBy('amenity_id')->get();

        return view('customer.booking.packages-experiences', compact('booking', 'summary', 'packages', 'experiences'));
    }

    public function saveExperiences(Request $request)
    {
        $booking = session('booking');
        if (! $booking || empty($booking['accommodation_id'])) {
            return redirect()->route('booking.villas');
        }

        $validated = $request->validate([
            'package_id' => 'nullable|integer|exists:packages,package_id',
            'experiences' => 'nullable|array',
            'experiences.*' => 'integer|min:0|max:50',
        ]);

        $validIds = Amenity::pluck('amenity_id')->all();
        $chosen = [];
        foreach ($validated['experiences'] ?? [] as $amenityId => $quantity) {
            if ($quantity > 0 && in_array((int) $amenityId, $validIds)) {
                $chosen[(int) $amenityId] = (int) $quantity;
            }
        }

        $booking['package_id'] = $validated['package_id'] ?? null;
        $booking['experiences'] = $chosen;
        session(['booking' => $booking]);

        return redirect()->route('booking.guest-details');
    }

    // "Sign in to fill in your details", comes back here after login
    public function signIn()
    {
        return Auth::check()
            ? redirect()->route('booking.guest-details')
            : redirect()->guest(route('login'));
    }

    public function guestDetails()
    {
        $booking = session('booking');
        if (! $booking || empty($booking['accommodation_id'])) {
            return redirect()->route('booking.villas');
        }

        $summary = $this->buildSummary($booking);
        $paymentMethods = self::PAYMENT_METHODS;
        $guest = $this->signedInGuest();

        // prefill from the account + last used phone number
        $prefill = [];
        if ($guest) {
            [$first, $last] = array_pad(explode(' ', trim($guest->name), 2), 2, '');
            $prefill = [
                'first_name' => $first,
                'last_name' => $last,
                'email' => $guest->email,
                'mobile_number' => $guest->reservations()->whereNotNull('mobile_number')->latest()->value('mobile_number'),
            ];
        }

        return view('customer.booking.guest-details', compact('booking', 'summary', 'paymentMethods', 'guest', 'prefill'));
    }

    public function confirm(Request $request, GuestMailer $mailer)
    {
        $booking = session('booking');
        if (! $booking || empty($booking['accommodation_id'])) {
            return redirect()->route('booking.villas');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'mobile_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 ]{7,20}$/'],
            'special_requests' => 'nullable|string|max:500',
            'payment_method' => 'required|in:' . implode(',', array_keys(self::PAYMENT_METHODS)),
            'create_account' => 'nullable|boolean',
            'terms' => 'accepted',
        ]);

        $summary = $this->buildSummary($booking);

        $guest = $this->signedInGuest();

        // Only make a new account here. An email that already has one needs its owner
        // to sign in, otherwise anyone could add bookings to someone else's account.
        if (! $guest && ! empty($validated['create_account']) && User::where('email', $validated['email'])->exists()) {
            return back()->withInput()->withErrors([
                'email' => 'An account already uses this email. Sign in to book with it, or untick “Create an account”.',
            ]);
        }

        $reservation = DB::transaction(function () use ($validated, $booking, $summary, $guest) {
            // Lock the villa and check again: it may have been booked since the guest picked it.
            $villa = Accommodation::whereKey($booking['accommodation_id'])->lockForUpdate()->first();
            if (! $villa || ! $this->isFree($villa, $booking)) {
                return null;
            }

            $userId = $guest?->getKey();
            if (! $guest && ! empty($validated['create_account'])) {
                $user = User::create([
                    'email' => $validated['email'],
                    'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                    'password' => Str::random(32),
                ]);
                $userId = $user->getKey();
            }

            $reservation = Reservation::create([
                'user_id' => $userId,
                'accommodation_id' => $booking['accommodation_id'],
                'package_id' => $summary['package']->package_id ?? null,
                'check_in_date' => $booking['check_in_date'],
                'check_out_date' => $booking['check_out_date'],
                'rooms' => $booking['rooms'],
                'adults' => $booking['adults'],
                'children' => $booking['children'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'mobile_number' => $validated['mobile_number'],
                'special_requests' => $validated['special_requests'] ?? null,
                'payment_method' => $validated['payment_method'],
                'villa_total' => $summary['villaTotal'],
                'package_price' => $summary['packageTotal'],
                'total_price' => $summary['total'],
                'status' => 'pending',
            ]);

            foreach ($summary['experiences'] as $experience) {
                ReservationExperience::create([
                    'reservation_id' => $reservation->reservation_id,
                    'amenity_id' => $experience->amenity_id,
                    'quantity' => $experience->quantity,
                    'unit_price' => $experience->price_per_use,
                    'subtotal' => $experience->subtotal,
                ]);
            }

            return $reservation;
        });

        if (! $reservation) {
            unset($booking['accommodation_id']);
            session(['booking' => $booking]);

            return redirect()->route('booking.villas')->withErrors([
                'accommodation_id' => "Sorry, {$summary['villa']?->accommodation_name} was just booked for these dates. Please choose another villa.",
            ]);
        }

        $mailer->received($reservation);

        session()->forget('booking');
        session(['last_reservation_id' => $reservation->reservation_id]);

        // Bank transfer ay manual na ve-verify; ang iba ay dadaan sa Xendit.
        if ($reservation->payment_method !== 'bank_transfer') {
            return redirect()->route('payment.start', $reservation->reservation_id);
        }

        return redirect()->route('booking.confirmation', $reservation->reservation_id);
    }

    // only for whoever just booked (session check)
    public function confirmation($id)
    {
        abort_unless((int) session('last_reservation_id') === (int) $id, 404);

        $reservation = Reservation::query()
            ->select(
                'reservations.*',
                'accommodations.accommodation_name',
                'accommodations.villa_type',
                'accommodations.price_per_night',
                'accommodations.image_path',
                'packages.package_name',
                'packages.max_guests'
            )
            ->join('accommodations', 'accommodations.accommodation_id', '=', 'reservations.accommodation_id')
            ->leftJoin('packages', 'packages.package_id', '=', 'reservations.package_id')
            ->where('reservations.reservation_id', $id)
            ->firstOrFail();

        $experiences = ReservationExperience::query()
            ->select('reservation_experiences.*', 'amenities.amenity_name', 'amenities.unit_label')
            ->join('amenities', 'amenities.amenity_id', '=', 'reservation_experiences.amenity_id')
            ->where('reservation_experiences.reservation_id', $id)
            ->get();

        $nights = (int) $reservation->check_in_date->diffInDays($reservation->check_out_date);
        $paymentMethods = self::PAYMENT_METHODS;

        return view('customer.booking.confirmation', compact('reservation', 'experiences', 'nights', 'paymentMethods'));
    }

    // Logged in customer or null (staff book as guests)
    private function signedInGuest(): ?User
    {
        $user = Auth::user();

        return $user && $user->hasRole(User::ROLE_CUSTOMER) ? $user : null;
    }

    // Not under maintenance and no approved or checked-in stay on these nights
    private function isFree(Accommodation $villa, array $booking): bool
    {
        return Accommodation::whereKey($villa->getKey())
            ->freeBetween($booking['check_in_date'], $booking['check_out_date'])
            ->exists();
    }

    private function nights(array $booking): int
    {
        return (int) Carbon::parse($booking['check_in_date'])->diffInDays(Carbon::parse($booking['check_out_date']));
    }

    // Totals for the summary and the saved reservation
    private function buildSummary(array $booking): array
    {
        $nights = $this->nights($booking);
        $villa = Accommodation::find($booking['accommodation_id'] ?? null);
        $package = empty($booking['package_id']) ? null : Package::find($booking['package_id']);

        $chosen = $booking['experiences'] ?? [];
        $experiences = Amenity::whereIn('amenity_id', array_keys($chosen))
            ->orderBy('amenity_id')
            ->get()
            ->map(function ($experience) use ($chosen) {
                $experience->quantity = $chosen[$experience->amenity_id];
                $experience->subtotal = $experience->price_per_use * $experience->quantity;

                return $experience;
            });

        $villaTotal = $villa ? $villa->price_per_night * $nights : 0;
        $packageTotal = $package ? (float) $package->price : 0;
        $experiencesTotal = $experiences->sum('subtotal');

        return [
            'nights' => $nights,
            'guests' => $booking['adults'] + $booking['children'],
            'villa' => $villa,
            'package' => $package,
            'experiences' => $experiences,
            'villaTotal' => $villaTotal,
            'packageTotal' => $packageTotal,
            'experiencesTotal' => $experiencesTotal,
            'total' => $villaTotal + $packageTotal + $experiencesTotal,
        ];
    }
}