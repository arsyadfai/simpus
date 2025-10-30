<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient; // <-- Pastikan ini di-import
use Faker\Factory as Faker; // <-- Pastikan ini di-import

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Inisialisasi Faker
        $faker = Faker::create('id_ID'); // Menggunakan lokal Indonesia

        // Buat 15 data pasien palsu
        foreach (range(1, 15) as $index) {
            Patient::create([
                'nik'           => $faker->unique()->numerify('3201################'), // NIK 16 digit
                
                // INI BAGIAN YANG DIPERBAIKI:
                // Kita pisah logikanya agar tidak error "call on null"
                'bpjs_number'   => $faker->boolean(80) // 80% kemungkinan punya BPJS
                                    ? $faker->numerify('000#########') // 10 digit angka
                                    : null, // 20% kemungkinan null (tidak punya)
                                    
                'name'         => $faker->name,
                'birth_date'   => $faker->date(),
                'gender'       => $faker->randomElement(['M', 'F']),
                'address'      => $faker->address,
                'phone'        => $faker->phoneNumber,
            ]);
        }
    }
}

