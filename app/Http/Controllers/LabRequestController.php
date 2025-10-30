<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LabRequestController extends Controller
{
    public function up(): void
{
    Schema::create('lab_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('medical_record_id')->constrained()->onDelete('cascade');
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
        $table->text('jenis_tes_diminta'); // Misal: "Darah Lengkap, Urin Lengkap"
        $table->enum('status', ['pending', 'selesai', 'dibatalkan'])->default('pending');
        $table->timestamps();
    });
}
//
}
