<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi (mass assignable).
     * Ini adalah perbaikan untuk error MassAssignmentException.
     */
    protected $fillable = [
        'nik',
        'bpjs_number',
        'name',
        'birth_date',
        'gender',
        'address',
        'phone',
    ];

    /**
     * Definisikan relasi (Nanti akan berguna)
     * Satu pasien bisa punya banyak rekam medis.
     */
    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }
}
