<?php
// app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient; // <-- TAMBAHKAN INI
use App\Models\MedicalRecord;
use Carbon\Carbon; // <-- Import Carbon untuk tanggal

class AdminController extends Controller
{
   public function index()
{
    // Ambil data statistik
    $totalPatients = Patient::count();
    $todayVisits = MedicalRecord::whereDate('created_at', today())->count();
    $monthVisits = MedicalRecord::whereMonth('created_at', Carbon::now()->month)
                                 ->whereYear('created_at', Carbon::now()->year)
                                 ->count();

    // Kirim data ke view
    return view('admin.dashboard', [
        'totalPatients' => $totalPatients,
        'todayVisits' => $todayVisits,
        'monthVisits' => $monthVisits,
    ]);
}
}
