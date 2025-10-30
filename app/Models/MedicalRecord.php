<?php
// app/Models/MedicalRecord.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi (mass assignable).
     * Pastikan SEMUA kolom form ada di sini.
     */
    protected $fillable = [
        'patient_id', // <-- Ini yang diminta error
        'doctor_id',  // <-- Ini juga perlu
        'keluhan',
        'anamnesis',
        'diagnosis',
        'terapi',
    ];

    // Definisikan relasi ke Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Definisikan relasi ke Dokter (User)
    public function doctor()
    {
        // Pastikan model User Abang diimport atau gunakan namespace lengkap
        // use App\Models\User; di atas, atau:
        return $this->belongsTo(\App\Models\User::class, 'doctor_id'); 
    }
}
