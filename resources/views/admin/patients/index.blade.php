<!-- File: resources/views/admin/patients/index.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Pasien') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Tombol Tambah Pasien Baru -->
                    <a href="{{ route('admin.patients.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 mb-4">
                        + Tambah Pasien Baru
                    </a>

                    <!-- Pesan Sukses (jika ada) -->
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Tabel Daftar Pasien -->
                    <div class="overflow-x-auto">
                        <!-- Form Pencarian -->
                    <div class="mb-4">
                        <form action="{{ route('admin.patients.index') }}" method="GET">
                            <div class="flex items-center">
                                <x-text-input type="text" name="search" placeholder="Cari NIK atau Nama Pasien..." class="flex-grow mr-2" value="{{ request('search') }}"/>
                                <x-primary-button type="submit">
                                    Cari
                                </x-primary-button>
                                @if(request('search'))
                                <a href="{{ route('admin.patients.index') }}" class="ml-2 text-sm text-gray-600 underline">Reset</a>
                                @endif
                            </div>
                        </form>
                    </div>
                    <!-- Akhir Form Pencarian -->

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. BPJS</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Lahir</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($patients as $patient)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $patient->nik }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $patient->bpjs_number }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <a href="{{ route('admin.patients.show', $patient->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                                {{ $patient->name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $patient->birth_date }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <!-- (Nanti di sini kita tambahkan tombol Edit/Hapus) -->
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            Belum ada data pasien.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <!-- Pagination Links -->
                    <div class="mt-4">
                        {{ $patients->links() }}
                    </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
