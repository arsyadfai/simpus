<!-- File: resources/views/admin/patients/create.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pasien Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Tampilkan Error Validasi -->
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                            <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulir Tambah Pasien -->
                    <form action="{{ route('admin.patients.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- NIK -->
                            <div>
                                <x-input-label for="nik" :value="__('NIK')" />
                                <x-text-input id="nik" class="block mt-1 w-full" type="text" name="nik" :value="old('nik')" required autofocus />
                            </div>

                            <!-- No. BPJS -->
                            <div>
                                <x-input-label for="bpjs_number" :value="__('Nomor BPJS')" />
                                <x-text-input id="bpjs_number" class="block mt-1 w-full" type="text" name="bpjs_number" :value="old('bpjs_number')" />
                            </div>

                            <!-- Tempat untuk menampilkan status BPJS -->
                            <div id="bpjs-status-container" class="mt-2 text-sm hidden">
                                <span id="bpjs-status-icon"></span>
                                <span id="bpjs-status-message" class="font-medium"></span>
                                <span id="bpjs-patient-name" class="text-gray-600"></span>
                            </div>

                            <!-- Nama Lengkap -->
                            <div class="md:col-span-2">
                                <x-input-label for="name" :value="__('Nama Lengkap')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required />
                            </div>

                            <!-- Tanggal Lahir -->
                            <div>
                                <x-input-label for="birth_date" :value="__('Tanggal Lahir')" />
                                <x-text-input id="birth_date" class="block mt-1 w-full" type="date" name="birth_date" :value="old('birth_date')" required />
                            </div>

                            <!-- Jenis Kelamin -->
                            <div>
                                <x-input-label for="gender" :value="__('Jenis Kelamin')" />
                                <select name="gender" id="gender" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">Pilih...</option>
                                    <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Laki-laki (M)</option>
                                    <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Perempuan (F)</option>
                                </select>
                            </div>

                            <!-- No. Telepon -->
                            <div>
                                <x-input-label for="phone" :value="__('No. Telepon')" />
                                <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" />
                            </div>

                            <!-- Alamat -->
                            <div class="md:col-span-2">
                                <x-input-label for="address" :value="__('Alamat')" />
                                <textarea id="address" name="address" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address') }}</textarea>
                            </div>
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.patients.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Simpan Pasien') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    const nikInput = document.getElementById('nik');
    const bpjsInput = document.getElementById('bpjs_number');
    const nameInput = document.getElementById('name');
    const statusContainer = document.getElementById('bpjs-status-container');
    const statusIcon = document.getElementById('bpjs-status-icon');
    const statusMessage = document.getElementById('bpjs-status-message');
    const patientName = document.getElementById('bpjs-patient-name');
    let checkTimeout;

    nikInput.addEventListener('input', function() {
        // Hapus timeout lama jika user masih mengetik
        clearTimeout(checkTimeout);
        statusContainer.classList.add('hidden'); // Sembunyikan status lama

        const nikValue = this.value.trim();

        // Hanya cek jika NIK >= 16 digit
        if (nikValue.length >= 16) {
            // Tunggu 1 detik setelah user berhenti ketik, baru cek
            checkTimeout = setTimeout(() => {
                checkNikToFakeBpjs(nikValue);
            }, 1000); // 1000 ms = 1 detik
        }
    });

    async function checkNikToFakeBpjs(nik) {
        statusMessage.textContent = 'Mengecek NIK ke BPJS...';
        statusIcon.textContent = '⏳';
        statusContainer.classList.remove('hidden', 'text-green-700', 'text-red-700', 'text-yellow-700');
        statusContainer.classList.add('text-gray-700'); // Warna loading
        patientName.textContent = ''; // Kosongkan nama

        try {
            const response = await fetch(`/api/fake/bpjs/check-nik/${nik}`); // Panggil API palsu kita
            const data = await response.json();

            if (!response.ok) {
                // Jika API mengembalikan error (404 Not Found, 400 Bad Request)
                statusIcon.textContent = '⚠️';
                statusMessage.textContent = data.message || 'Error tidak diketahui.';
                statusContainer.classList.remove('text-gray-700');
                statusContainer.classList.add('text-yellow-700'); // Warna peringatan
            } else if (data.success && data.data && data.data.statusPeserta === 'Aktif') {
                // Jika sukses dan aktif
                statusIcon.textContent = '✅';
                statusMessage.textContent = 'BPJS Aktif.';
                statusContainer.classList.remove('text-gray-700');
                statusContainer.classList.add('text-green-700'); // Warna sukses
                patientName.textContent = ` (${data.data.nama})`; // Tampilkan nama dari API

                // Otomatis isi nomor BPJS dan Nama jika belum diisi
                if (!bpjsInput.value && data.data.noKartu) {
                    bpjsInput.value = data.data.noKartu;
                }
                // if (!nameInput.value && data.data.nama) {
                //     nameInput.value = data.data.nama; // Opsional: Isi nama otomatis?
                // }

            } else {
                // Jika sukses tapi tidak aktif
                statusIcon.textContent = '❌';
                statusMessage.textContent = 'BPJS Tidak Aktif.';
                statusContainer.classList.remove('text-gray-700');
                statusContainer.classList.add('text-red-700'); // Warna error
            }

        } catch (error) {
            console.error('Error fetching fake BPJS:', error);
            statusIcon.textContent = '🔥';
            statusMessage.textContent = 'Gagal terhubung ke server API palsu.';
            statusContainer.classList.remove('text-gray-700');
            statusContainer.classList.add('text-red-700');
        }
    }
</script>

</x-app-layout>
