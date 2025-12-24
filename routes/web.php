<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController; // Tambahkan ini
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Update rute dashboard agar mengirim data jumlah laporan
Route::get('/dashboard', function () {
    $count = \App\Models\Report::where('user_id', auth()->id())->count();
    return view('dashboard', compact('count'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    // Tambahkan baris ini agar /reports bisa diakses kembali
    Route::resource('reports', ReportController::class);
});

require __DIR__.'/auth.php';
