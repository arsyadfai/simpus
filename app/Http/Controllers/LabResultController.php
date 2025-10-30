<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LabResultController extends Controller
{
    public function up(): void
{
    Schema::create('lab_results', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lab_request_id')->constrained()->onDelete('cascade');
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('lab_staff_id')->constrained('users')->onDelete('cascade'); // Petugas Lab yang input
        $table->text('hasil_tes'); // Misal: "Leukosit: 12000, Hemoglobin: 14"
        $table->text('catatan_lab')->nullable();
        $table->timestamps();
    });
}


}
