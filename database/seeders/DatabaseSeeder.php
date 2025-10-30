<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil PatientSeeder (yang sudah Abang buat)
        $this->call(PatientSeeder::class);

        // PANGGIL SEEDER RME BARU KITA
        $this->call(MedicalRecordSeeder::class);

        // Catatan: Seeder untuk User (admin, dokter, lab)
        // tidak kita panggil karena Abang membuatnya
        // secara manual via Registrasi. Ini sudah benar.
    }
}

