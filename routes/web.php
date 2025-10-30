<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- WAJIB TAMBAHKAN INI

// Import Controller Role Anda
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\GeminiController;
use App\Http\Controllers\FakeApiController; // <-- Pastikan ini diimport

/*
|--------------------------------------------------------------------------
| Halaman Depan
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Rute API Palsu (BPJS & SATUSEHAT) - TARUH DI SINI
|--------------------------------------------------------------------------
*/
// --- Rute untuk API Palsu ---
Route::get('/api/fake/bpjs/check-nik/{nik}', [FakeApiController::class, 'checkBpjsByNik'])->name('api.fake.bpjs.checkNik');
Route::post('/api/fake/satusehat/send-rme', [FakeApiController::class, 'sendRmeToSatuSehat'])->name('api.fake.satusehat.sendRme');
// ----------------------------


/*
|--------------------------------------------------------------------------
| PENGARAH ROLE (ROLE REDIRECTOR)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    // Ambil role dari user yang sedang login
    $role = Auth::user()->role; 

    // Arahkan berdasarkan rolenya
    if ($role == 'admin') {
        return redirect()->route('admin.dashboard');
    } 
    elseif ($role == 'dokter') {
        return redirect()->route('dokter.dashboard');
    } 
    elseif ($role == 'lab') {
        return redirect()->route('lab.dashboard');
    } 
    else {
        // Jika rolenya tidak dikenal, logout saja
        Auth::logout();
        return redirect('/login')->with('error', 'Role Anda tidak terdaftar.');
    }
})->middleware(['auth', 'verified'])->name('dashboard'); // <-- Nama 'dashboard' ini penting

/*
|--------------------------------------------------------------------------
| Dashboard & Fitur Per Role
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    // Rute CRUD Pasien untuk Admin
    Route::resource('admin/patients', PatientController::class)->names('admin.patients');
});

Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/dashboard', [DokterController::class, 'index'])->name('dokter.dashboard');
    // Rute CRUD Rekam Medis untuk Dokter
    Route::resource('dokter/records', MedicalRecordController::class)->names('dokter.records');
});

Route::middleware(['auth', 'role:lab'])->group(function () {
    Route::get('/lab/dashboard', [LabController::class, 'index'])->name('lab.dashboard');
    // TODO: Letakkan rute khusus lab lainnya di sini
});

/*
|--------------------------------------------------------------------------
| Profile & API Routes (yang butuh login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rute untuk API Gemini (dipanggil oleh JavaScript)
    Route::post('/api/gemini/diagnose', [GeminiController::class, 'getDiagnosisHelp'])->name('api.gemini.diagnose');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (bawaan Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

