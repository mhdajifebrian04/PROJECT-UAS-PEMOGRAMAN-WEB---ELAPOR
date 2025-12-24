<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
{
    $reports = Report::where('user_id', Auth::id())->latest()->get();
    // Pastikan folder 'reports' dan file 'index.blade.php' ada
    return view('reports.index', compact('reports')); 
}

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required',
            'attachment' => 'nullable|file|mimes:jpg,png,jpeg,mp4|max:10240',
        ]);

        $fileName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Simpan ke folder storage
            $file->move(storage_path('app/public/uploads'), $fileName);
        }

        Report::create([
            'user_id' => Auth::id(),
            'judul' => $request->title,
            'lokasi' => $request->location,
            'deskripsi' => $request->description,
            'file_pendukung' => $fileName,
            'status' => 'Diajukan',
            'kategori' => 'Umum',
        ]);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil!');
    }

    public function show(Report $report)
    {
        if ($report->user_id !== Auth::id()) { abort(403); }
        return view('reports.show', compact('report'));
    }

    // --- TAMBAHAN FITUR EDIT DAN DELETE ---

    public function edit(Report $report)
    {
        if ($report->user_id !== Auth::id()) { abort(403); }
        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        if ($report->user_id !== Auth::id()) { abort(403); }

        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'description' => 'required',
            'attachment' => 'nullable|file|mimes:jpg,png,jpeg,mp4|max:10240',
        ]);

        $data = [
            'judul' => $request->title,
            'lokasi' => $request->location,
            'deskripsi' => $request->description,
        ];

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/uploads'), $fileName);
            $data['file_pendukung'] = $fileName;
        }

        $report->update($data);

        return redirect()->route('reports.index')->with('success', 'Laporan diperbarui!');
    }

    public function destroy(Report $report)
    {
        if ($report->user_id !== Auth::id()) { abort(403); }
        
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Laporan dihapus!');
    }
}
