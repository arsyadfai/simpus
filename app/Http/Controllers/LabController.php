<?php
// app/Http/Controllers/LabController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LabRequest; // <-- Tambahkan ini

class LabController extends Controller
{
    /**
     * Menampilkan dashboard Petugas Lab.
     */
    public function index()
    {
        // Ambil semua permintaan lab yang masih 'pending'
        $pendingRequests = LabRequest::where('status', 'pending')
                                    ->with('patient', 'doctor') // Ambil data pasien & dokter
                                    ->orderBy('created_at', 'asc')
                                    ->get();

        return view('lab.dashboard', compact('pendingRequests'));
    }
}
