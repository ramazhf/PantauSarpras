<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Location;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['facility', 'location'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->get();
        $facilities = Facility::all();
        $locations = Location::all();

        return view('admin.reports.index', compact('reports', 'facilities', 'locations'));
    }

    public function show(Report $report)
    {
        $report->load(['facility', 'location', 'progressLogs.user']);
        return view('admin.reports.show', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'facility_id' => 'required|exists:facilities,id',
            'location_id' => 'required|exists:locations,id',
            'judul_laporan' => 'required|string|max:150',
            'detail_kerusakan' => 'required|string',
        ]);

        $report->update($validated);
        return back()->with('success', 'Detail laporan kerusakan berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        if ($report->foto) {
            Storage::disk('public')->delete($report->foto);
        }
        $report->delete();
        return redirect()->route('admin.reports.index')->with('success', 'Laporan kerusakan berhasil dihapus.');
    }
}