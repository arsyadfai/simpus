<?php
// app/Http/Controllers/FakeApiController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // <-- Import Log

class FakeApiController extends Controller
{
    /**
     * Fungsi Pura-pura Cek Status BPJS berdasarkan NIK
     * Akan dipanggil oleh JavaScript dari form tambah pasien.
     */
    public function checkBpjsByNik($nik)
    {
        Log::info('FAKE BPJS CHECK: NIK diterima -> ' . $nik);

        // --- Logika Palsu ---
        // Kita anggap NIK tertentu aktif, yang lain tidak.
        if (in_array($nik, ['3201011005880001', '5171031507900003'])) { // NIK Budi & Ahmad
            return response()->json([
                'success' => true,
                'message' => 'Peserta Aktif.',
                'data' => [
                    'noKartu' => '000' . substr($nik, 4, 9), // Buat No. BPJS palsu
                    'nama' => ($nik == '3201011005880001') ? 'Budi Santoso (dari API)' : 'Ahmad Subagja (dari API)',
                    'statusPeserta' => 'Aktif',
                ]
            ]);
        } elseif ($nik == '3509022011950002') { // NIK Citra
             return response()->json([
                'success' => false,
                'message' => 'Peserta Tidak Aktif / Tidak Ditemukan.',
                'data' => null
            ], 404); // Beri status 404 jika tidak ketemu
        } else {
             return response()->json([
                'success' => false,
                'message' => 'NIK tidak valid atau tidak terdaftar.',
                'data' => null
            ], 400); // Beri status 400 jika NIK aneh
        }
        // --- Akhir Logika Palsu ---
    }

    /**
     * Fungsi Pura-pura Kirim Data RME ke SATUSEHAT
     * Akan dipanggil oleh Controller setelah RME disimpan.
     */
    public function sendRmeToSatuSehat(Request $request)
    {
        $dataRme = $request->all();
        Log::info('FAKE SATUSEHAT SEND: Data RME diterima -> ', $dataRme);

        // --- Logika Palsu ---
        // Kita hanya akan cek apakah data ada, lalu kembalikan sukses.
        if (!empty($dataRme['patient_id']) && !empty($dataRme['keluhan'])) {
             return response()->json([
                'success' => true,
                'message' => 'Data RME (format FHIR palsu) berhasil diterima oleh SATUSEHAT.',
                'transaction_id' => 'SATUSEHAT-' . uniqid() // Buat ID transaksi palsu
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Data RME tidak lengkap.'
            ], 400);
        }
         // --- Akhir Logika Palsu ---
    }
}

