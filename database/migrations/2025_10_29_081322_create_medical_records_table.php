<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/...._create_medical_records_table.php
public function up(): void
{
    Schema::create('medical_records', function (Blueprint $table) {
        $table->id();

        // Relasi ke tabel patients
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');

        // Relasi ke tabel users (siapa dokter yang memeriksa)
        $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');

        $table->text('keluhan'); // Keluhan utama pasien
        $table->text('anamnesis')->nullable(); // Hasil pemeriksaan fisik
        $table->text('diagnosis')->nullable(); // Diagnosis penyakit (bisa dibantu AI)
        $table->text('terapi')->nullable(); // Resep obat / tindakan

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
