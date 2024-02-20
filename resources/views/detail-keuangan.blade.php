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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-4">Total Pembayaran Hari Ini</h2>
                    @foreach ($totalPembayaranPerDay as $date => $totalPembayaran)
                        @php
                            // Calculate total payment for the current day
                            $totalPayment = array_sum($totalPembayaran);
                        @endphp
                        <p class="text-lg font-bold mb-2">Rp {{ number_format($totalPayment, 2, ',', '.') }}</p>
                    @endforeach
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-4">Total Pembayaran Minggu Ini</h2>
                    @foreach ($totalPembayaranMingguIni as $payment)
                        <p class="text-lg font-bold mb-2">Rp {{ number_format($payment, 2, ',', '.') }}</p>
                    @endforeach
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-4">Total Payments Bulan Ini</h2>
                    @foreach ($totalPembayaranBulanIni as $payment)
                        <p class="text-lg font-bold mb-2">Rp {{ number_format($payment, 2, ',', '.') }}</p>
                    @endforeach
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-4">Total Pembayaran Hari Ini Batal</h2>
                    @foreach ($totalPembayaranHariIniBatal as $totalPembayaranBatal)
                        <p class="text-lg font-bold mb-2">Rp {{ number_format($totalPembayaranBatal, 2, ',', '.') }}</p>
                    @endforeach
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-4">Total Pembayaran Minggu Ini Batal</h2>
                    @foreach ($totalPembayaranMingguIniBatal as $paymentBatal)
                        <p class="text-lg font-bold mb-2">Rp {{ number_format($paymentBatal, 2, ',', '.') }}</p>
                    @endforeach
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-semibold mb-4">Total Payments Bulan Ini Batal</h2>
                    @foreach ($totalPembayaranBulanIniBatal as $paymentBatal)
                        <p class="text-lg font-bold mb-2">Rp {{ number_format($paymentBatal, 2, ',', '.') }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
