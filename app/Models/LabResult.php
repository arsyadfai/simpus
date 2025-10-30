<?php
// app/Models/LabResult.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_request_id',
        'patient_id',
        'lab_staff_id',
        'hasil_tes',
        'catatan_lab',
    ];

    // Relasi: Hasil ini milik Permintaan Lab yang mana
    public function request() {
        return $this->belongsTo(LabRequest::class, 'lab_request_id');
    }

    // Relasi: Hasil ini diinput oleh Petugas Lab siapa
    public function staff() {
        return $this->belongsTo(User::class, 'lab_staff_id');
    }
}

