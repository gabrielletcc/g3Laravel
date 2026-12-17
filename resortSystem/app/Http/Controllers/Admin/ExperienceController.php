<?php

namespace App\Http\Controllers\Admin;

use App\Models\Amenity;
use App\Models\ReservationExperience;
use Illuminate\Http\Request;

class ExperienceController extends AdminController
{
    public function index()
    {
        $experiences = Amenity::orderBy('amenity_id')->get();

        return view('admin.Experiences', compact('experiences'));
    }

    public function create()
    {
        return view('admin.ExperienceForm', ['experience' => new Amenity(['guests_per_unit' => 1, 'unit_label' => 'guest', 'counter_label' => 'No. of guests'])]);
    }

    public function store(Request $request)
    {
        $experience = Amenity::create($this->validated($request));

        $this->logAction("Added experience {$experience->amenity_name}");

        return redirect()->route('admin.experiences.index')->with('success', "{$experience->amenity_name} was added.");
    }

    public function edit($id)
    {
        return view('admin.ExperienceForm', ['experience' => Amenity::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $experience = Amenity::findOrFail($id);
        $experience->update($this->validated($request));

        $this->logAction("Updated experience {$experience->amenity_name}");

        return redirect()->route('admin.experiences.index')->with('success', "{$experience->amenity_name} was updated.");
    }

    public function destroy($id)
    {
        $experience = Amenity::findOrFail($id);

        if (ReservationExperience::where('amenity_id', $experience->amenity_id)->exists()) {
            return back()->with('error', "{$experience->amenity_name} was booked by guests, so it can't be deleted.");
        }

        $name = $experience->amenity_name;
        $experience->delete();

        $this->logAction("Deleted experience {$name}");

        return redirect()->route('admin.experiences.index')->with('success', "{$name} was deleted.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'amenity_name' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'overview' => 'nullable|string|max:3000',
            'price_per_use' => 'required|numeric|min:0|max:999999',
            'unit_label' => 'required|string|max:50',
            'counter_label' => 'required|string|max:50',
            'guests_per_unit' => 'required|integer|min:1|max:20',
            'image_path' => 'nullable|string|max:255',
        ], [
            'amenity_name.required' => 'Please enter the experience name.',
            'price_per_use.required' => 'Please enter the price.',
        ], [
            'price_per_use' => 'price',
            'unit_label' => 'price unit',
            'counter_label' => 'counter label',
            'guests_per_unit' => 'guests per booking',
        ]);
    }
}
