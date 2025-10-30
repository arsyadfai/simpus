<?php

namespace App\Http\Controllers;

use App\Models\Patient; // <-- IMPORT INI
use Illuminate\Http\Request;
use App\Models\MedicalRecord;

class PatientController extends Controller
{
    /**
     * Menampilkan daftar semua pasien.
     */
    public function index(Request $request) // <-- Tambahkan Request $request
{
    $query = Patient::query(); // Mulai query builder

    // Jika ada input search
    if ($request->has('search') && $request->search != '') {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', '%' . $searchTerm . '%')
              ->orWhere('nik', 'like', '%' . $searchTerm . '%');
        });
    }

    $patients = $query->orderBy('created_at', 'desc')->paginate(10); // Ambil hasil dengan pagination

    return view('admin.patients.index', compact('patients'));
}

    /**
     * Menampilkan form untuk menambah pasien baru.
     */
    public function create()
    {
        // Nanti kita akan buat view-nya di Langkah 4
        return view('admin.patients.create');
    }

    /**
     * Menyimpan pasien baru ke database.
     */
    /**
     * Menyimpan pasien baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data (sangat penting)
        // GANTI DARI SINI
        $validatedData = $request->validate([
            'nik' => 'required|string|max:20|unique:patients',
            'bpjs_number' => 'nullable|string|max:30|unique:patients,bpjs_number',
            'name' => 'required|string|max:150',
            'birth_date' => 'required|date',
            'gender' => 'required|in:M,F',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
        ]);

        // Simpan HANYA data yang sudah divalidasi
        Patient::create($validatedData);
        // SAMPAI SINI

        // Arahkan kembali ke halaman index pasien dengan pesan sukses
        return redirect()->route('admin.patients.index')
                         ->with('success', 'Data Pasien baru berhasil ditambahkan.');
    }
    public function show($id)
{
    $patient = Patient::findOrFail($id);
    // Ambil riwayat RME pasien ini, urutkan dari terbaru
    $medicalRecords = MedicalRecord::where('patient_id', $id)
                                    ->with('doctor') // Ambil data dokter terkait
                                    ->orderBy('created_at', 'desc')
                                    ->get();

    return view('admin.patients.show', compact('patient', 'medicalRecords'));
}

}
