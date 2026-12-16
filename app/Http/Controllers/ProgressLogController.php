<?php

namespace App\Http\Controllers;

use App\Models\ProgressLog;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressLogController extends Controller
{
    public function store(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status_baru' => 'required|in:pending,on_progress,delayed,done',
            'catatan' => 'required|string',
        ]);

        ProgressLog::create([
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'status_baru' => $validated['status_baru'],
            'catatan' => $validated['catatan'],
        ]);

        $report->update(['status' => $validated['status_baru']]);

        return back()->with('success', 'Progres perbaikan berhasil dicatat dan status diperbarui.');
    }

    public function update(Request $request, ProgressLog $progressLog)
    {
        $validated = $request->validate([
            'status_baru' => 'required|in:pending,on_progress,delayed,done',
            'catatan' => 'required|string',
        ]);

        $progressLog->update($validated);
        $progressLog->report->update(['status' => $validated['status_baru']]);

        return back()->with('success', 'Catatan progres berhasil diubah.');
    }

    public function destroy(ProgressLog $progressLog)
    {
        $progressLog->delete();
        return back()->with('success', 'Log progres berhasil dihapus.');
    }
}