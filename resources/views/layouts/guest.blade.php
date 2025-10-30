<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMPUS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts (Vite) -->
        <!-- Ini akan memuat app.css (yang Abang pilih tadi) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- 
         Class .dark-gradient-background ini dipanggil dari
         file app.css Abang.
        -->
        <div class="dark-gradient-background min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            
            <!-- Logo Anda -->
            <div>
                <a href="/">
                    <!-- 
                    INI BAGIAN YANG HARUS DIGANTI, BANG
                    
                    Ganti <x-application-logo ... /> ini
                    dengan tag <img> logo Abang, contohnya:
                    
                    <img src="{{ asset('images/logo-simpus.png') }}" alt="Logo SIMPUS" class="w-24 h-auto">
                    
                    (Pastikan file logo-simpus.png ada di folder 'public/images/')
                    -->
                   <img src="{{ asset('images/logo-simpus.png') }}" alt="Logo SIMPUS" class="w-24 h-auto">
                </a>
            </div>

            <!-- 
              Card login ini tetap putih polos (bg-white)
              agar kontras dan bersih.
            -->
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-xl overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>

