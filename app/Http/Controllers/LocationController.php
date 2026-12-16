<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount('reports')->latest()->get();
        return view('admin.locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_gedung' => 'required|string|max:100',
            'lantai' => 'required|string|max:50',
            'ruangan' => 'required|string|max:100',
        ]);

        Location::create($validated);
        return back()->with('success', 'Data lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'nama_gedung' => 'required|string|max:100',
            'lantai' => 'required|string|max:50',
            'ruangan' => 'required|string|max:100',
        ]);

        $location->update($validated);
        return back()->with('success', 'Data lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return back()->with('success', 'Data lokasi berhasil dihapus.');
    }
}