<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Location;
use App\Models\Report;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'on_progress' => Report::where('status', 'on_progress')->count(),
            'delayed' => Report::where('status', 'delayed')->count(),
            'done' => Report::where('status', 'done')->count(),
            'facilities' => Facility::count(),
            'locations' => Location::count(),
        ];

        $recentReports = Report::with(['facility', 'location'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentReports'));
    }
}