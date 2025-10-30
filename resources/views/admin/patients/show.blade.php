<!-- File: resources/views/admin/patients/show.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pasien: {{ $patient->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Detail Data Pasien -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Data Diri Pasien</h3>
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-2 text-sm">
                        <div><dt class="font-semibold">NIK:</dt><dd>{{ $patient->nik ?: '-' }}</dd></div>
                        <div><dt class="font-semibold">No. BPJS:</dt><dd>{{ $patient->bpjs_number ?: '-' }}</dd></div>
                        <div><dt class="font-semibold">Nama:</dt><dd>{{ $patient->name }}</dd></div>
                        <div><dt class="font-semibold">Tgl Lahir:</dt><dd>{{ $patient->birth_date ? \Carbon\Carbon::parse($patient->birth_date)->isoFormat('D MMMM YYYY') : '-' }}</dd></div>
                        <div><dt class="font-semibold">Jenis Kelamin:</dt><dd>{{ $patient->gender == 'M' ? 'Laki-laki' : ($patient->gender == 'F' ? 'Perempuan' : '-') }}</dd></div>
                        <div><dt class="font-semibold">No. Telepon:</dt><dd>{{ $patient->phone ?: '-' }}</dd></div>
                        <div class="md:col-span-2"><dt class="font-semibold">Alamat:</dt><dd>{{ $patient->address ?: '-' }}</dd></div>
                    </dl>
                    <div class="mt-4 flex justify-end">
                         <a href="{{ route('admin.patients.edit', $patient->id) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:border-yellow-700 focus:ring ring-yellow-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Edit Data Pasien
                        </a>
                    </div>
                </div>
            </div>

            <!-- Histori Rekam Medis -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">Histori Kunjungan / Rekam Medis</h3>
                    @if($medicalRecords->isEmpty())
                        <p class="text-gray-500">Belum ada riwayat kunjungan.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($medicalRecords as $record)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <p class="text-sm text-gray-500 mb-1">
                                        Tanggal Kunjungan: {{ $record->created_at->isoFormat('dddd, D MMMM YYYY [jam] HH:mm') }}
                                    </p>
                                    <p class="text-sm text-gray-500 mb-2">
                                        Dokter: {{ $record->doctor->name ?? 'N/A' }}
                                    </p>
                                    <dl class="text-sm space-y-1">
                                        <div><dt class="font-semibold">Keluhan:</dt><dd>{{ $record->keluhan }}</dd></div>
                                        <div><dt class="font-semibold">Anamnesis/Pemeriksaan:</dt><dd>{{ $record->anamnesis ?: '-' }}</dd></div>
                                        <div><dt class="font-semibold">Diagnosis:</dt><dd>{{ $record->diagnosis ?: '-' }}</dd></div>
                                        <div><dt class="font-semibold">Terapi:</dt><dd>{{ $record->terapi ?: '-' }}</dd></div>
                                    </dl>
                                    <!-- TODO: Tombol lihat detail RME jika perlu -->
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

             <div class="mt-4">
                <a href="{{ route('admin.patients.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                    &larr; Kembali ke Daftar Pasien
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
