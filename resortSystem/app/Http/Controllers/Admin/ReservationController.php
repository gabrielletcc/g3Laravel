<?php

namespace App\Http\Controllers\Admin;

use App\Models\Accommodation;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\ReservationExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationController extends AdminController
{
    public const STATUSES = [
        'pending' => 'Pending payment',
        'confirmed' => 'Confirmed',
        'cancelled' => 'Cancelled',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => 'nullable|in:pending,confirmed,cancelled',
            'search' => 'nullable|string|max:100',
        ]);

        $status = $filters['status'] ?? null;
        $search = trim($filters['search'] ?? '');

        $reservations = DB::table('reservations')
            ->select('reservations.*', 'accommodations.accommodation_name')
            ->join('accommodations', 'reservations.accommodation_id', '=', 'accommodations.accommodation_id')
            ->when($status, fn ($query) => $query->where('reservations.status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $id = (int) preg_replace('/\D/', '', $search);

                $query->where(function ($inner) use ($search, $id) {
                    $inner->where('reservations.first_name', 'like', "%{$search}%")
                        ->orWhere('reservations.last_name', 'like', "%{$search}%")
                        ->orWhere('reservations.email', 'like', "%{$search}%")
                        ->orWhere('accommodations.accommodation_name', 'like', "%{$search}%");

                    if ($id > 0) {
                        $inner->orWhere('reservations.reservation_id', $id);
                    }
                });
            })
            ->orderByDesc('reservations.check_in_date')
            ->paginate(10)
            ->withQueryString();

        $counts = Reservation::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.Reservations', [
            'reservations' => $reservations,
            'counts' => $counts,
            'allCount' => $counts->sum(),
            'status' => $status,
            'search' => $search,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show($id)
    {
        $reservation = $this->findReservation($id);

        return view('admin.ReservationShow', [
            'reservation' => $reservation,
            'experiences' => $this->experiencesFor($id),
            'statuses' => self::STATUSES,
        ]);
    }

    public function edit($id)
    {
        $reservation = $this->findReservation($id);

        return view('admin.ReservationEdit', [
            'reservation' => $reservation,
            'experiences' => $this->experiencesFor($id),
            'villas' => Accommodation::orderBy('price_per_night')->get(),
            'packages' => Package::orderBy('price')->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'mobile_number' => ['required', 'regex:/^\+?[0-9 ]{7,20}$/'],
            'accommodation_id' => 'required|exists:accommodations,accommodation_id',
            'package_id' => 'nullable|exists:packages,package_id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'adults' => 'required|integer|min:1|max:20',
            'children' => 'required|integer|min:0|max:10',
            'status' => 'required|in:pending,confirmed,cancelled',
            'special_requests' => 'nullable|string|max:1000',
        ], [
            'mobile_number.regex' => 'Please enter a valid mobile number, for example +63 917 555 2862.',
            'check_out_date.after' => 'Check-out must be after check-in.',
            'accommodation_id.required' => 'Please choose a villa.',
        ]);

        $villa = Accommodation::findOrFail($validated['accommodation_id']);
        $guests = $validated['adults'] + $validated['children'];

        if ($guests > $villa->capacity) {
            return back()->withInput()->withErrors([
                'adults' => "{$villa->accommodation_name} sleeps up to {$villa->capacity} guests.",
            ]);
        }

        $checkIn = Carbon::parse($validated['check_in_date']);
        $checkOut = Carbon::parse($validated['check_out_date']);

        if ($validated['status'] !== 'cancelled') {
            $overlap = Reservation::where('accommodation_id', $villa->accommodation_id)
                ->where('reservation_id', '!=', $reservation->reservation_id)
                ->where('status', '!=', 'cancelled')
                ->whereDate('check_in_date', '<', $checkOut)
                ->whereDate('check_out_date', '>', $checkIn)
                ->exists();

            if ($overlap) {
                return back()->withInput()->withErrors([
                    'check_in_date' => "{$villa->accommodation_name} is already booked for part of these dates.",
                ]);
            }
        }

        $nights = $checkIn->diffInDays($checkOut);
        $villaTotal = $nights * (float) $villa->price_per_night;
        $packagePrice = $validated['package_id'] ? (float) Package::find($validated['package_id'])->price : 0;
        $experienceTotal = (float) ReservationExperience::where('reservation_id', $reservation->reservation_id)->sum('subtotal');

        $reservation->update(array_merge($validated, [
            'villa_total' => $villaTotal,
            'package_price' => $packagePrice,
            'total_price' => $villaTotal + $packagePrice + $experienceTotal,
        ]));

        $this->logAction('Updated reservation '.$this->code($reservation->reservation_id));

        return redirect()->route('admin.reservations.show', $reservation->reservation_id)
            ->with('success', 'Reservation updated.');
    }

    public function updateStatus(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update(['status' => $validated['status']]);

        $this->logAction('Marked reservation '.$this->code($reservation->reservation_id).' as '.self::STATUSES[$validated['status']]);

        return back()->with('success', 'Status changed to '.self::STATUSES[$validated['status']].'.');
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $code = $this->code($reservation->reservation_id);

        DB::transaction(function () use ($reservation) {
            ReservationExperience::where('reservation_id', $reservation->reservation_id)->delete();
            $reservation->delete();
        });

        $this->logAction("Deleted reservation {$code}");

        return redirect()->route('admin.reservations.index')->with('success', "Reservation {$code} was deleted.");
    }

    private function findReservation($id)
    {
        $reservation = DB::table('reservations')
            ->select('reservations.*', 'accommodations.accommodation_name', 'accommodations.price_per_night', 'packages.package_name')
            ->join('accommodations', 'reservations.accommodation_id', '=', 'accommodations.accommodation_id')
            ->leftJoin('packages', 'reservations.package_id', '=', 'packages.package_id')
            ->where('reservations.reservation_id', $id)
            ->first();

        abort_unless($reservation, 404);

        return $reservation;
    }

    private function experiencesFor($id)
    {
        return DB::table('reservation_experiences')
            ->select('reservation_experiences.*', 'amenities.amenity_name')
            ->join('amenities', 'reservation_experiences.amenity_id', '=', 'amenities.amenity_id')
            ->where('reservation_experiences.reservation_id', $id)
            ->get();
    }

    private function code($id): string
    {
        return 'CDL-'.str_pad($id, 6, '0', STR_PAD_LEFT);
    }
}
