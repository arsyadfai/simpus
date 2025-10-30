<?php
// app/Http/Controllers/GeminiController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // <-- Import HTTP Client Laravel
use Illuminate\Support\Facades\Log; // <-- Import Log untuk debug

class GeminiController extends Controller
{
    /**
     * Fungsi untuk meminta bantuan diagnosis ke Gemini.
     * Ini akan dipanggil oleh JavaScript (fetch) dari form RME.
     */
    public function getDiagnosisHelp(Request $request)
    {
        // 1. Validasi input (pastikan keluhan tidak kosong)
        $request->validate(['keluhan' => 'required|string|min:10']);

        $keluhanPasien = $request->input('keluhan');
        $apiKey = config('services.gemini.key'); // Ambil API Key dari .env

        if (!$apiKey) {
            Log::error('GEMINI_API_KEY tidak diatur.'); // Log error
            return response()->json(['error' => 'GEMINI_API_KEY tidak diatur.'], 500);
        }

        // 2. Siapkan URL dan data untuk API
        // INI YANG BENAR
        $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=' . $apiKey;
        // 3. System Prompt: Memberi instruksi pada AI
        $systemPrompt = "Anda adalah asisten medis (co-pilot) untuk dokter di Puskesmas. Berikan 3 kemungkinan diagnosis (diferensial diagnosis) berdasarkan keluhan pasien. JAWAB HANYA DIAGNOSISNYA SAJA, tanpa basa-basi pembuka atau penutup. Format jawaban: '1. [Diagnosis 1]\n2. [Diagnosis 2]\n3. [Diagnosis 3]'";

        // 4. User Prompt: Keluhan dari pasien
        $userPrompt = "Keluhan Pasien: " . $keluhanPasien;

        // 5. Kirim request ke Gemini API menggunakan HTTP Client Laravel
        try {
            $response = Http::post($apiUrl, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $userPrompt]
                        ]
                    ]
                ],
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemPrompt]
                    ]
                ]
            ]);

            // Log respons mentah dari Gemini (untuk debug)
            Log::info('Gemini API Response: ', $response->json());

            // 6. Ambil hasil teks dari respons JSON
            $generatedText = $response->json('candidates.0.content.parts.0.text');

            if ($generatedText) {
                return response()->json(['diagnosis_suggestion' => $generatedText]);
            } else {
                // Jika AI tidak memberi jawaban
                Log::warning('Respon AI tidak valid atau kosong.', $response->json());
                return response()->json(['error' => 'Tidak mendapat respons dari AI. Coba lagi.'], 500);
            }

        } catch (\Exception $e) {
            // Tangani jika ada error koneksi
            Log::error('Gemini API Exception: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
