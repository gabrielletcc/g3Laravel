<?php

namespace App\Http\Controllers\Admin;

use App\Models\Accommodation;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VillaController extends AdminController
{
    public function index()
    {
        $villas = Accommodation::orderBy('price_per_night')->get();

        return view('admin.Villas', compact('villas'));
    }

    public function create()
    {
        return view('admin.VillaForm', ['villa' => new Accommodation(['availability_status' => 'available', 'min_guests' => 1])]);
    }

    public function store(Request $request)
    {
        $villa = Accommodation::create($this->validated($request));

        $this->logAction("Added villa {$villa->accommodation_name}");

        return redirect()->route('admin.villas.index')->with('success', "{$villa->accommodation_name} was added.");
    }

    public function edit($id)
    {
        return view('admin.VillaForm', ['villa' => Accommodation::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $villa = Accommodation::findOrFail($id);
        $villa->update($this->validated($request, $villa->accommodation_id));

        $this->logAction("Updated villa {$villa->accommodation_name}");

        return redirect()->route('admin.villas.index')->with('success', "{$villa->accommodation_name} was updated.");
    }

    public function destroy($id)
    {
        $villa = Accommodation::findOrFail($id);

        if (Reservation::where('accommodation_id', $villa->accommodation_id)->exists()) {
            return back()->with('error', "{$villa->accommodation_name} has reservations, so it can't be deleted. Mark it unavailable instead.");
        }

        $name = $villa->accommodation_name;
        $villa->delete();

        $this->logAction("Deleted villa {$name}");

        return redirect()->route('admin.villas.index')->with('success', "{$name} was deleted.");
    }

    private function validated(Request $request, $ignoreId = null): array
    {
        $validated = $request->validate([
            'accommodation_name' => ['required', 'string', 'max:100', Rule::unique('accommodations', 'accommodation_name')->ignore($ignoreId, 'accommodation_id')],
            'category' => 'nullable|string|max:100',
            'villa_type' => 'nullable|string|max:100',
            'description' => 'required|string|max:500',
            'overview' => 'nullable|string|max:3000',
            'highlights' => 'nullable|string|max:1000',
            'bed_setup' => 'nullable|string|max:100',
            'size_sqm' => 'nullable|integer|min:1|max:5000',
            'min_guests' => 'required|integer|min:1|max:50',
            'capacity' => 'required|integer|min:1|max:50|gte:min_guests',
            'price_per_night' => 'required|numeric|min:0|max:9999999',
            'availability_status' => 'required|in:available,unavailable',
            'image_path' => 'nullable|string|max:255',
        ], [
            'accommodation_name.required' => 'Please enter the villa name.',
            'accommodation_name.unique' => 'A villa with this name already exists.',
            'capacity.gte' => 'Max guests must be at least the minimum guests.',
            'price_per_night.required' => 'Please enter the nightly rate.',
        ], [
            'capacity' => 'max guests',
            'min_guests' => 'minimum guests',
            'size_sqm' => 'size',
        ]);

        return $validated;
    }
}
