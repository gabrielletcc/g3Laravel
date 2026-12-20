<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Amenity;

// Static-ish guest pages: home, villas, experiences.
class PageController extends Controller
{
    public function home()
    {
        $booking = session('booking', []);
        $villas = Accommodation::bookable()
            ->orderBy('accommodation_id')
            ->get();

        return view('customer.home', compact('booking', 'villas'));
    }

    public function villas()
    {
        $villas = Accommodation::bookable()
            ->orderBy('accommodation_id')
            ->get();

        return view('customer.villas', compact('villas'));
    }

    public function experiences()
    {
        $experiences = Amenity::orderBy('amenity_id')->get();

        return view('customer.experiences', compact('experiences'));
    }
}
