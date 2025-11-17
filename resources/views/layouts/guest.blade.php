<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ asset('img/logo-labkom.png') }}">
        <title>{{ config('app.name', 'Lab Komputer') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-100 to-indigo-200">
            
            <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl border border-gray-200 overflow-hidden sm:rounded-xl">
                
                <div class="flex items-center justify-center gap-4 mb-8">
                    <a href="/">
                        <x-application-logo class="w-16 h-16 fill-current text-gray-600" />
                    </a>
                    <span class="text-2xl font-semibold text-gray-700">
                        Lab Komputer IT
                    </span>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>