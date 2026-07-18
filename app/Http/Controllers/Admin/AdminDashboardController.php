<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

            'totalReports' => Report::count(),

            'pendingReports' => Report::where('status', 'Menunggu')->count(),

            'processingReports' => Report::where('status', 'Diproses')->count(),

            'finishedReports' => Report::where('status', 'Selesai')->count(),

        ]);
    }

    public function reports(Request $request)
    {
        $query = Report::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(10)
            ->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        $report->load('user');

        return view('admin.reports.show', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
        ]);

        $report->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}
