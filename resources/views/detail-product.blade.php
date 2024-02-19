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

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <p class="text-2xl font-bold mb-5">Detail Product Yang Tersedia : </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($product as $item)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-lg font-semibold">Nama Makanan : {{ $item->name }} <br> Stok :
                            {{ $item->stock }} </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
d
