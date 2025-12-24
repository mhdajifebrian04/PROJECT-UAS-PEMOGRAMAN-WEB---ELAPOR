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
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
        ]);

        Report::create([
            'user_id'   => Auth::id(),
            'judul'     => $request->title,
            'deskripsi' => $request->description,
            'lokasi'    => $request->location,
            'kategori'  => 'Umum', // Anda bisa menambah input kategori di form nanti
            'status'    => 'Diajukan',
        ]);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dibuat!');
    }
}
