<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Amenity;

class PageController extends Controller
{
    public function home()
    {
        $booking = session('booking', []);
        $villas = Accommodation::where('availability_status', 'available')
            ->orderBy('accommodation_id')
            ->get();

        return view('Home', compact('booking', 'villas'));
    }

    public function villas()
    {
        $villas = Accommodation::where('availability_status', 'available')
            ->orderBy('accommodation_id')
            ->get();

        return view('Villas', compact('villas'));
    }

    public function experiences()
    {
        $experiences = Amenity::orderBy('amenity_id')->get();

        return view('Experiences', compact('experiences'));
    }
}
