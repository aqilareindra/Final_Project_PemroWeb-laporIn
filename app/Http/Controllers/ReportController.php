<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = auth()->user()
            ->reports()
            ->latest()
            ->get();

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('lapor');
    }

    public function store(Request $request)
    {
        $request->validate([
            'location' => 'required',
            'category' => 'required',
            'description' => 'required',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $request->file('photo')->store('reports', 'public');

        Report::create([
            'user_id' => auth()->id(),

            'location' => $request->location,
            'category' => $request->category,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('reports.create')
            ->with('success', 'Laporan berhasil dikirim.');
    }

    public function show(Report $report)
    {
        abort_if(
            $report->user_id !== auth()->id(),
            403
        );

        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        abort_if(
            $report->user_id !== auth()->id(),
            403
        );

        if ($report->status !== 'Menunggu') {
            abort(403, 'Laporan yang sedang diproses atau selesai tidak dapat diedit.');
        }

        return view('reports.edit', compact('report'));
    }
}
