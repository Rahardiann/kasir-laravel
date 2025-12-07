<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel Kasir') }}</title>

    {{-- ===================== PRINT CSS ===================== --}}
    <style>
        @media print {

            /* ===============================
               MODE PRINT CERDAS
               Jika ada .print-area → hanya itu yang dicetak
               Jika tidak ada → halaman normal dicetak
            =============================== */

            /* Sembunyikan semua elemen */
            body * {
                visibility: hidden !important;
            }

            /* Tampilkan hanya elemen print-area */
            .print-area,
            .print-area * {
                visibility: visible !important;
            }

            /* Posisi agar hasil print rapi */
            .print-area {
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Sembunyikan tombol print */
            .print-area button {
                display: none !important;
            }

            /* ===============================
               FALLBACK → Jika halaman TIDAK punya print-area
               Maka tampilkan seluruh halaman seperti biasa
            =============================== */
            body:not(:has(.print-area)) * {
                visibility: visible !important;
            }

            /* Sembunyikan navbar dan tombol pada fallback */
            body:not(:has(.print-area)) nav,
            body:not(:has(.print-area)) button {
                display: none !important;
                visibility: hidden !important;
            }

        }
    </style>

    {{-- ===================== TOM SELECT ===================== --}}
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    {{-- ===================== VITE ===================== --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

    <div class="min-h-screen">

        {{-- NAVIGATION --}}
        @include('layouts.navigation')

        {{-- PAGE HEADER --}}
        @hasSection('header')
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    @yield('header')
                </div>
            </header>
        @endif

        {{-- PAGE CONTENT --}}
        <main class="p-4">
            @yield('content')
        </main>

    </div>

</body>
</html>
