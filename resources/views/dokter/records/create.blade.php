<!-- File: resources/views/dokter/records/create.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Rekam Medis Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Tampilkan Error Validasi Laravel -->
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

                    <!-- Tampilkan Error dari AI (via JavaScript) -->
                    <div id="ai-error-container" class="hidden mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <strong>Error AI:</strong> <span id="ai-error-message"></span>
                    </div>

                    <!-- Formulir Tambah RME -->
                    <form action="{{ route('dokter.records.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 gap-6">

                            <!-- Pilih Pasien -->
                            <div>
                                <x-input-label for="patient_id" :value="__('Pasien')" />
                                <select name="patient_id" id="patient_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">Pilih Pasien...</option>
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}">{{ $patient->name }} (NIK: {{ $patient->nik }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Keluhan -->
                            <div>
                                <x-input-label for="keluhan" :value="__('Keluhan Utama Pasien')" />
                                <textarea id="keluhan" name="keluhan" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('keluhan') }}</textarea>
                            </div>

                            <!-- Anamnesis / Pemeriksaan Fisik -->
                            <div>
                                <x-input-label for="anamnesis" :value="__('Anamnesis / Pemeriksaan Fisik')" />
                                <textarea id="anamnesis" name="anamnesis" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('anamnesis') }}</textarea>
                            </div>

                            <hr/>

                            <!-- Diagnosis -->
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <x-input-label for="diagnosis" :value="__('Diagnosis')" />

                                    <!-- TOMBOL AI GEMINI -->
                                    <button type="button" id="get-ai-diagnosis" class="inline-flex items-center px-3 py-1 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-500 focus:outline-none focus:border-purple-700 focus:ring ring-purple-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        ✨ Dapatkan Bantuan Diagnosis (AI)
                                    </button>
                                </div>
                                <textarea id="diagnosis" name="diagnosis" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('diagnosis') }}</textarea>
                                <p id="ai-loading" class="hidden text-sm text-gray-500 mt-1">Sedang bertanya pada AI, harap tunggu...</p>
                            </div>

                            <!-- Terapi / Resep Obat -->
                            <div>
                                <x-input-label for="terapi" :value="__('Terapi / Resep Obat')" />
                                <textarea id="terapi" name="terapi" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('terapi') }}</textarea>
                            </div>
                        </div>
                        <div>
                            <x-input-label for="terapi" :value="__('Terapi / Resep Obat')" />
                            <textarea id="terapi" name="terapi" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('terapi') }}</textarea>
                        </div>

                        <!-- ===== TAMBAHKAN KODE DI BAWAH INI ===== -->
                        <div class="md:col-span-2 border-t pt-4 mt-4">
                            <h4 class="text-md font-medium text-gray-700 mb-2">Permintaan Tes Laboratorium</h4>
                            <x-input-label for="permintaan_lab" :value="__('Jenis Tes yang Diminta (Pisahkan dengan koma)')" />
                            <textarea id="permintaan_lab" name="permintaan_lab" rows="2" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Contoh: Darah Lengkap, Urin Lengkap, Gula Darah Sewaktu">{{ old('permintaan_lab') }}</textarea>
                            <x-input-error :messages="$errors->get('permintaan_lab')" class="mt-2" />
                        </div>                       
                        </div> 
                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Simpan Rekam Medis') }}
                            </x-primary-button>
                        </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>

    <!-- SCRIPT JAVASCRIPT UNTUK PANGGIL AI -->
    <script>
        document.getElementById('get-ai-diagnosis').addEventListener('click', async function() {
            const keluhan = document.getElementById('keluhan').value;
            const diagnosisTextarea = document.getElementById('diagnosis');
            const loadingText = document.getElementById('ai-loading');
            const errorContainer = document.getElementById('ai-error-container');
            const errorMessage = document.getElementById('ai-error-message');
            const button = this;

            // Validasi sederhana
            if (keluhan.length < 10) {
                alert('Harap isi keluhan pasien terlebih dahulu (minimal 10 karakter).');
                return;
            }

            // Tampilkan loading & nonaktifkan tombol
            loadingText.classList.remove('hidden');
            errorContainer.classList.add('hidden');
            button.disabled = true;

            try {
                // Kirim request ke API Gemini kita
                const response = await fetch('{{ route("api.gemini.diagnose") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // <-- Token CSRF Laravel
                    },
                    body: JSON.stringify({
                        keluhan: keluhan
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    // Tampilkan error jika API gagal
                    throw new Error(data.error || 'Respon AI tidak valid');
                }

                // Masukkan hasil diagnosis dari AI ke textarea
                diagnosisTextarea.value = data.diagnosis_suggestion;

            } catch (error) {
                // Tampilkan error koneksi atau lainnya
                errorMessage.textContent = error.message;
                errorContainer.classList.remove('hidden');
            } finally {
                // Sembunyikan loading & aktifkan tombol lagi
                loadingText.classList.add('hidden');
                button.disabled = false;
            }
        });
    </script>
</x-app-layout>
