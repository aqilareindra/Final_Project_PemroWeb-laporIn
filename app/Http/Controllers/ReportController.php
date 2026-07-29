<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        return view('reports.create');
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

    public function update(Request $request, Report $report)
    {
        abort_if(
            $report->user_id !== auth()->id(),
            403
        );

        if ($report->status !== 'Menunggu') {
            abort(403);
        }

        $request->validate([
            'location' => 'required',
            'category' => 'required',
            'description' => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $report->photo;

        if ($request->hasFile('photo')) {

            Storage::disk('public')->delete($report->photo);

            $photoPath = $request->file('photo')
                ->store('reports', 'public');
        }

        $report->update([
            'location' => $request->location,
            'category' => $request->category,
            'description' => $request->description,
            'photo' => $photoPath,
        ]);

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Laporan berhasil diperbarui.');
    } 

    public function destroy(Report $report)
    {
        abort_if(
            $report->user_id !== auth()->id(),
            403
        );

        if ($report->status !== 'Menunggu') {
            abort(403);
        }

        Storage::disk('public')->delete($report->photo);

        $report->delete();

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}
