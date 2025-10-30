<?php
// app/Models/LabRequest.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'medical_record_id',
        'patient_id',
        'doctor_id',
        'jenis_tes_diminta',
        'status',
    ];

    // Relasi: Permintaan ini milik Pasien siapa
    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    // Relasi: Permintaan ini dibuat oleh Dokter siapa
    public function doctor() {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Relasi: Permintaan ini punya satu Hasil Lab
    public function result() {
        return $this->hasOne(LabResult::class);
    }
}

