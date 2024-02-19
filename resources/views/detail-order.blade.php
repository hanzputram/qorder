<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Your Roles, ') }} {{ Auth::user()->roles }}
        </h2>
    </x-slot>

    <head>
        <link
            href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text&family=Rubik+Wet+Paint&family=UnifrakturCook:wght@700&display=swap"
            rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
            crossorigin="anonymous"></script>
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    </head>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('laporan') }}" class="text-gray-600 hover:text-gray-900">
            <i class='bx bx-left-arrow-alt text-3xl'></i>
        </a>
    </div>

    <p class="px-4 font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
        Transaksi Sukes :
    </p>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-4">
                    Transaksi Berhasil Hari Ini</h2>
                <p class="text-3xl font-bold">{{ $ordersTodaySuccess->count() }}</p>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-4">Transaksi Berhasil Minggu Ini</h2>
                <p class="text-3xl font-bold">{{ $ordersThisWeekSuccess->count() }}</p>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-4">Transaksi Berhasil Bulan Ini</h2>
                <p class="text-3xl font-bold">{{ $ordersThisMonthSuccess->count() }}</p>
            </div>
        </div>

    </div>
    <p class="px-4 font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">

        Transaksi Batal :
    </p>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-4">Transaksi Dibatalkan Hari Ini</< /h2>
                    <p class="text-3xl font-bold">{{ $ordersTodayCancelled->count() }}</p>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-4">Transaksi Dibatalkan Minggu Ini
                </h2>
                <p class="text-3xl font-bold">{{ $ordersThisWeekCancelled->count() }}</p>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-4">Transaksi Dibatalkan Bulan Ini
                </h2>
                <p class="text-3xl font-bold">{{ $ordersThisMonthCancelled->count() }}</p>
            </div>
        </div>
    </div>

</x-app-layout>
