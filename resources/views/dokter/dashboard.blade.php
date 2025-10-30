<!-- File: resources/views/dokter/dashboard.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dokter Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Salam Pembuka -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    {{ __("Selamat datang, Dr.") }} <span class="font-bold">{{ Auth::user()->name }}!</span>
                    <p class="text-gray-600 text-sm">Gunakan menu di bawah untuk mengelola rekam medis pasien.</p>
                </div>
            </div>

            <!-- Pesan Sukses (jika ada) -->
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('satusehat_error'))
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded shadow-sm">
                <strong>Peringatan SATUSEHAT:</strong> {{ session('satusehat_error') }}
            </div>
            @endif

            <!-- Kartu Menu Navigasi -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Menu Navigasi Dokter</h3>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   <ul class="space-y-4">

                       <!-- Link Buat RME Baru -->
                       <li>
                           <a href="{{ route('dokter.records.create') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-green-100 transition ease-in-out duration-150">
                               <!-- Ikon -->
                               <div class="flex-shrink-0 bg-green-200 rounded-md p-2">
                                    <svg class="h-6 w-6 text-green-700" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                               </div>
                               <div class="ml-4">
                                   <p class="text-lg font-semibold text-green-800">Buat Rekam Medis (RME) Baru</p>
                                   <p class="text-sm text-gray-600">Isi keluhan, diagnosis, dan terapi untuk pasien.</p>
                               </div>
                           </a>
                       </li>

                       <!-- Link Lihat Daftar RME (Contoh) -->
                       <li>
                           <a href="#" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition ease-in-out duration-150 cursor-not-allowed opacity-60">
                               <!-- Ikon -->
                               <div class="flex-shrink-0 bg-gray-200 rounded-md p-2">
                                    <svg class="h-6 w-6 text-gray-700" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9 6 9-6M3 7V5a2 2 0 012-2h14a2 2 0 012 2v2" />
                                    </svg>
                               </div>
                               <div class="ml-4">
                                   <p class="text-lg font-semibold text-gray-800">Lihat Histori Rekam Medis</p>
                                   <p class="text-sm text-gray-500">(Coming Soon)</p>
                               </div>
                           </a>
                       </li>
                   </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
