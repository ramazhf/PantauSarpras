<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::withCount('reports')->latest()->get();
        return view('admin.facilities.index', compact('facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'icon' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        Facility::create($validated);
        return back()->with('success', 'Kategori fasilitas berhasil ditambahkan.');
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'icon' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        $facility->update($validated);
        return back()->with('success', 'Kategori fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return back()->with('success', 'Kategori fasilitas berhasil dihapus.');
    }
}