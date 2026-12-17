<?php

namespace App\Http\Controllers\Admin;

use App\Models\Package;
use App\Models\Reservation;
use Illuminate\Http\Request;

class PackageController extends AdminController
{
    public function index()
    {
        $packages = Package::orderBy('price')->get();

        return view('admin.Packages', compact('packages'));
    }

    public function create()
    {
        return view('admin.PackageForm', ['package' => new Package(['max_guests' => 2])]);
    }

    public function store(Request $request)
    {
        $package = Package::create($this->validated($request));

        $this->logAction("Added package {$package->package_name}");

        return redirect()->route('admin.packages.index')->with('success', "{$package->package_name} was added.");
    }

    public function edit($id)
    {
        return view('admin.PackageForm', ['package' => Package::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);
        $package->update($this->validated($request));

        $this->logAction("Updated package {$package->package_name}");

        return redirect()->route('admin.packages.index')->with('success', "{$package->package_name} was updated.");
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);

        if (Reservation::where('package_id', $package->package_id)->exists()) {
            return back()->with('error', "{$package->package_name} is part of existing reservations, so it can't be deleted.");
        }

        $name = $package->package_name;
        $package->delete();

        $this->logAction("Deleted package {$name}");

        return redirect()->route('admin.packages.index')->with('success', "{$name} was deleted.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'package_name' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'price' => 'required|numeric|min:0|max:999999',
            'max_guests' => 'required|integer|min:1|max:50',
            'inclusions_details' => 'required|string|max:2000',
            'image_path' => 'nullable|string|max:255',
        ], [
            'package_name.required' => 'Please enter the package name.',
            'inclusions_details.required' => 'Please list what the package includes, one per line.',
        ], [
            'max_guests' => 'max guests',
            'inclusions_details' => 'inclusions',
        ]);
    }
}
