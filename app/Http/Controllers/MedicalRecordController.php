<?php
// app/Http/Controllers/MedicalRecordController.php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient; // <-- Import Patient
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import Auth
use Illuminate\Support\Facades\Http; 
use Illuminate\Support\Facades\Log;
use App\Models\LabRequest; 
class MedicalRecordController extends Controller
{
    /**
     * Menampilkan daftar RME (bisa Abang buat nanti).
     */
    public function index()
    {
        // Untuk saat ini, kita arahkan ke dashboard dokter saja
        return redirect()->route('dokter.dashboard');
    }

    /**
     * Menampilkan form untuk membuat RME baru.
     */
    public function create()
    {
        // Ambil daftar pasien untuk dropdown
        $patients = Patient::orderBy('name', 'asc')->get();
        return view('dokter.records.create', compact('patients'));
    }

    /**
     * Menyimpan RME baru ke database.
     */
    public function store(Request $request)
{
    // 1. Validasi SEMUA input dari form RME
    $validatedData = $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'keluhan' => 'required|string',
        'anamnesis' => 'nullable|string',
        'diagnosis' => 'nullable|string',
        'terapi' => 'nullable|string',
    ]);

    // 2. Tambahkan ID dokter yang sedang login
    $validatedData['doctor_id'] = Auth::id();

    // 3. Simpan data RME ke database lokal
    $newRecord = MedicalRecord::create($validatedData);

        // 3a. Cek apakah ada permintaan lab
    if ($request->filled('permintaan_lab')) {
        $request->validate([
            'permintaan_lab' => 'string|max:1000'
        ]);

        LabRequest::create([
            'medical_record_id' => $newRecord->id,
            'patient_id' => $newRecord->patient_id,
            'doctor_id' => $newRecord->doctor_id,
            'jenis_tes_diminta' => $request->permintaan_lab,
            'status' => 'pending'
        ]);
    }
    // --- PANGGILAN LANGSUNG KE FAKE API ---
    try {
        // Buat instance FakeApiController
        $fakeApiController = new FakeApiController();

        // Siapkan data request palsu untuk dikirim
        $fakeRequest = new Request([
            'record_id' => $newRecord->id,
            'patient_id' => $newRecord->patient_id,
            'doctor_id' => $newRecord->doctor_id,
            'keluhan' => $newRecord->keluhan,
            'diagnosis' => $newRecord->diagnosis,
        ]);

        // Panggil method sendRmeToSatuSehat secara langsung
        $satuSehatResponse = $fakeApiController->sendRmeToSatuSehat($fakeRequest);

        // Dapatkan konten JSON dari respons
        $responseData = json_decode($satuSehatResponse->getContent(), true);

        // Cek apakah pengiriman palsu berhasil dari JSON
        if ($satuSehatResponse->getStatusCode() == 200 && isset($responseData['success']) && $responseData['success']) {
            Log::info('Data RME #' . $newRecord->id . ' berhasil dikirim (palsu via direct call) ke SATUSEHAT.', $responseData);
            // session()->flash('satusehat_success', 'Data RME juga berhasil dikirim ke SATUSEHAT.');
        } else {
            Log::error('Gagal mengirim data RME #' . $newRecord->id . ' (palsu via direct call) ke SATUSEHAT.', [
                'status' => $satuSehatResponse->getStatusCode(),
                'response' => $responseData
            ]);
             session()->flash('satusehat_error', 'Gagal mengirim data RME ke SATUSEHAT.');
        }

    } catch (\Exception $e) {
        Log::error('Exception saat memanggil FakeApiController->sendRmeToSatuSehat: ' . $e->getMessage());
         session()->flash('satusehat_error', 'Terjadi error internal saat mencoba mengirim data RME ke SATUSEHAT.');
    }
    // --- Akhir Panggilan Langsung ---


    // 4. Arahkan kembali ke dashboard dokter dengan pesan sukses
    return redirect()->route('dokter.dashboard')
                     ->with('success', 'Rekam Medis Pasien berhasil disimpan.');
}
}
