<!-- File: resources/views/admin/dashboard.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard Simpus') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Salam Pembuka -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    {{ __("Selamat datang kembali,") }} <span class="font-bold">{{ Auth::user()->name }}!</span>
                    <p class="text-gray-600 text-sm">Anda login sebagai ADMIN. Gunakan menu di bawah untuk mengelola sistem.</p>
                </div>
            </div>

            <!-- Grid untuk Kartu Statistik -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Statistik Sistem</h3>
             <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Kartu Total Pasien -->
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <!-- Heroicon: users -->
                        <svg class="h-6 w-6 text-white" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Total Pasien Terdaftar
                        </dt>
                        <dd class="text-3xl font-bold text-gray-900">
                            {{ $totalPatients ?? 0 }}
                        </dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Kunjungan Hari Ini -->
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <!-- Heroicon: calendar -->
                        <svg class="h-6 w-6 text-white" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Kunjungan Hari Ini
                        </dt>
                        <dd class="text-3xl font-bold text-gray-900">
                            {{ $todayVisits ?? 0 }}
                        </dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Kunjungan Bulan Ini -->
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                         <!-- Heroicon: calendar-days -->
                         <svg class="h-6 w-6 text-white" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                         </svg>
                    </div>
                    <div class="ml-4">
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Kunjungan Bulan Ini
                        </dt>
                        <dd class="text-3xl font-bold text-gray-900">
                            {{ $monthVisits ?? 0 }}
                        </dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Akhir Stat Cards -->

                <!-- Kartu Total Petugas (Contoh) -->
                 <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <!-- Ikon Petugas -->
                                <svg class="h-6 w-6 text-white" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h4a2 2 0 012 2v1m-4 0h4m-2 11h2m-2-4h2m-2-4h2M3 3l0 0" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <dt class="text-sm font-medium text-gray-500 truncate">
                                    Total Petugas
                                </dt>
                                <dd class="text-3xl font-bold text-gray-900">
                                    3 <!-- Ganti dengan data asli nanti -->
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Kartu Menu Navigasi -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Menu Navigasi</h3>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   <ul class="space-y-4">
                       <!-- Link Manajemen Pasien -->
                       <li>
                           <a href="{{ route('admin.patients.index') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-blue-100 transition ease-in-out duration-150">
                               <!-- Ikon -->
                               <div class="flex-shrink-0 bg-blue-200 rounded-md p-2">
                                    <svg class="h-6 w-6 text-blue-700" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-2.356M17 20v-2m0 2a3 3 0 01-5.356 2.356m5.356-2.356a3 3 0 00-5.356-2.356m0 0a3 3 0 01-5.356 2.356m5.356-2.356a3 3 0 00-5.356-2.356M12 11c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3z" />
                                    </svg>
                               </div>
                               <div class="ml-4">
                                   <p class="text-lg font-semibold text-blue-800">Manajemen Pasien</p>
                                   <p class="text-sm text-gray-600">Tambah, edit, dan lihat data seluruh pasien.</p>
                               </div>
                           </a>
                       </li>

                       <!-- Link Manajemen Petugas (Contoh) -->
                       <li>
                           <a href="#" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition ease-in-out duration-150 cursor-not-allowed opacity-60">
                               <!-- Ikon -->
                               <div class="flex-shrink-0 bg-gray-200 rounded-md p-2">
                                    <svg class="h-6 w-6 text-gray-700" xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h4a2 2 0 012 2v1m-4 0h4m-2 11h2m-2-4h2m-2-4h2M3 3l0 0" />
                                    </svg>
                               </div>
                               <div class="ml-4">
                                   <p class="text-lg font-semibold text-gray-800">Manajemen Petugas</p>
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
