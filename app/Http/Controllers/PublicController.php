<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $facilities = Facility::orderBy('nama_kategori')->get();
        $locations = Location::orderBy('nama_gedung')->get();

        $query = Report::with(['facility', 'location', 'progressLogs.user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_laporan', 'like', "%{$search}%")
                  ->orWhere('kode_laporan', 'like', "%{$search}%")
                  ->orWhere('nama_pelapor', 'like', "%{$search}%");
            });
        }

        $reports = $query->get();

        return view('public.portal', compact('facilities', 'locations', 'reports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'location_id' => 'required|exists:locations,id',
            'nama_pelapor' => 'required|string|max:100',
            'identitas_pelapor' => 'required|string|max:50',
            'judul_laporan' => 'required|string|max:150',
            'detail_kerusakan' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('reports', 'public');
        }

        $nextNumber = (Report::max('id') ?? 0) + 1;
        $validated['kode_laporan'] = 'LP-' . date('Ym') . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        $validated['status'] = 'pending';

        $report = Report::create($validated);

        return redirect()->route('public.portal')
            ->with('success', "Laporan berhasil dikirim dengan Kode Tiket: {$report->kode_laporan}");
    }
}