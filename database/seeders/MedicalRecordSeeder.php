<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\User;
use App\Models\MedicalRecord;
use Faker\Factory as Faker;

class MedicalRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1. Dapatkan SEMUA pasien yang ada di database
        $patients = Patient::all();

        // 2. Dapatkan SATU user dokter untuk dijadikan penulis RME
        // (Kita anggap Abang sudah buat 'dokter@example.com' manual)
        $dokter = User::where('role', 'dokter')->first();

        // 3. PENTING: Cek jika dokter ada
        if (!$dokter) {
            $this->command->error('Tidak ditemukan user dengan role "dokter". Silakan buat user dokter terlebih dahulu.');
            $this->command->info('Contoh: Buat user lab@example.com lalu ubah rolenya di phpMyAdmin.');
            return;
        }

        $this->command->info('Membuat RME dummy untuk ' . $patients->count() . ' pasien...');

        // 4. Loop untuk setiap pasien
        foreach ($patients as $patient) {
            
            // 5. Buat 1-3 data RME acak untuk tiap pasien
            $jumlahRme = rand(1, 3);

            for ($i = 0; $i < $jumlahRme; $i++) {
                MedicalRecord::create([
                    'patient_id'    => $patient->id,
                    'doctor_id'     => $dokter->id,
                    'keluhan'       => $faker->randomElement([
                                        'Demam dan batuk', 
                                        'Sakit kepala berdenyut', 
                                        'Nyeri ulu hati dan mual', 
                                        'Gatal-gatal di kulit tangan', 
                                        'Kontrol rutin bulanan'
                                     ]),
                    'anamnesis'     => 'Pasien mengeluh sejak ' . rand(1, 5) . ' hari yang lalu. Riwayat penyakit sebelumnya disangkal.',
                    'diagnosis'     => $faker->randomElement([
                                        'Common Cold (ISPA)', 
                                        'Cephalgia (Sakit Kepala)', 
                                        'Gastritis Akut', 
                                        'Dermatitis Kontak', 
                                        'Hipertensi (kontrol)'
                                     ]),
                    'terapi'        => 'Paracetamol 3x500mg. Istirahat cukup. Minum air putih hangat.',
                    'created_at'    => $faker->dateTimeBetween('-1 year', 'now') // Buat tanggal acak
                ]);
            }
        }

        $this->command->info('MedicalRecordSeeder: Selesai membuat RME dummy.');
    }
}

