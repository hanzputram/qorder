<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Your Roles, ') }} {{ Auth::user()->roles }}
        </h2>
    </x-slot>
    @php
        $i = 1;
    @endphp
    <div class="py-5">
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="{{ asset('css/app.css') }}" rel="stylesheet">
            <title>New Orders</title>
            <link
                href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text&family=Rubik+Wet+Paint&family=UnifrakturCook:wght@700&display=swap"
                rel="stylesheet">
        </head>

        <body class="bg-gray-100">
            <div>
                <div class="container mx-auto px-8 py-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {{-- first column --}}
                        <div class="group bg-white p-4 rounded shadow flex items-center justify-between relative">
                            <div>
                                <h2 class="text-2xl font-bold mb-2">{{ $pesananHariIni->count() }}</h2>
                                <p class="text-gray-600">Transaksi Baru Hari Ini</p>
                            </div>
                            {{-- Custom SVG Icon --}}
                            <svg width="108px" height="108px" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <g clip-path="url(#clip0_429_11099)">
                                        <path
                                            d="M5 3H19V21L17.9682 20.1156C17.2193 19.4737 16.1141 19.4737 15.3651 20.1156L14.3333 21L13.3016 20.1156C12.5526 19.4737 11.4474 19.4737 10.6984 20.1156L9.66667 21L8.63492 20.1156C7.88594 19.4737 6.78073 19.4737 6.03175 20.1156L5 21V3Z"
                                            stroke="#0007" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M15 7L9 7" stroke="#0007" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M15 11L9 11" stroke="#0007" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path d="M15 15L11 15" stroke="#0007" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_429_11099">
                                            <rect width="24" height="24" fill="white"></rect>
                                        </clipPath>
                                    </defs>
                                </g>
                            </svg>
                            <!-- Link -->
                            <a href="{{ route('detail.order') }}"
                                class="hidden absolute w-full font-bold text-white h-full left-0 justify-center items-center bg-[#404040d3] group-hover:flex">
                                View details >
                            </a>

                        </div>


                        {{-- second column --}}
                        <div class="group bg-white p-4 rounded shadow flex items-center justify-between relative">
                            <div>
                                <h2 class="text-2xl font-bold mb-2">{{ $meja->count() }}</h2>
                                <p class="text-gray-600">Total Meja</p>
                            </div>
                            {{-- Custom SVG Icon --}}
                            <svg width="115px" height="115px" viewBox="0 0 1024 1024" fill="#0006" class="icon"
                                version="1.1" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M521.58 516.763v-472.816c250.725 22.642 450.175 222.092 472.817 472.817h-472.816zM918.229 593.091h-435.436c-21.963 0-39.769-17.805-39.769-39.769 0 0 0 0 0 0v-435.463c-222.914 20.121-397.682 207.273-397.682 435.436 0 241.605 195.898 437.452 437.451 437.451 228.163 0 415.339-174.715 435.436-397.657z">
                                    </path>
                                </g>
                            </svg>
                            <a href="{{ route('detail.meja') }}"
                                class="hidden absolute w-full font-bold text-white h-full left-0 justify-center items-center bg-[#404040d3] group-hover:flex">View
                                details > </a>
                        </div>

                        {{-- third column --}}
                        <div class="group bg-white p-4 rounded shadow flex items-center justify-between relative">
                            <div class="">
                                {{-- Display total payment for today --}}
                                @foreach ($totalPembayaranPerDay as $date => $totalPembayaran)
                                    @php
                                        // Calculate total payment for the current day
                                        $totalPayment = array_sum($totalPembayaran);
                                    @endphp
                                    <h2 class="text-2xl font-bold mb-2">Rp
                                        {{ number_format($totalPayment, 2, ',', '.') }}</h2>
                                @endforeach
                                <p class="text-gray-600">Total Pembayaran Hari Ini</p>
                            </div>
                            {{-- Custom SVG Icon --}}
                            <svg fill="#0007" width="100px" height="100px" viewBox="0 0 16 16"
                                xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="1of"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M12.32 8a3 3 0 0 0-2-.7H5.63A1.59 1.59 0 0 1 4 5.69a2 2 0 0 1 0-.25 1.59 1.59 0 0 1 1.63-1.33h4.62a1.59 1.59 0 0 1 1.57 1.33h1.5a3.08 3.08 0 0 0-3.07-2.83H8.67V.31H7.42v2.3H5.63a3.08 3.08 0 0 0-3.07 2.83 2.09 2.09 0 0 0 0 .25 3.07 3.07 0 0 0 3.07 3.07h4.74A1.59 1.59 0 0 1 12 10.35a1.86 1.86 0 0 1 0 .34 1.59 1.59 0 0 1-1.55 1.24h-4.7a1.59 1.59 0 0 1-1.55-1.24H2.69a3.08 3.08 0 0 0 3.06 2.73h1.67v2.27h1.25v-2.27h1.7a3.08 3.08 0 0 0 3.06-2.73v-.34A3.06 3.06 0 0 0 12.32 8z">
                                    </path>
                                </g>
                            </svg>
                            <a href="{{ route('detail.uang') }}"
                                class="hidden absolute w-full font-bold text-white h-full left-0 justify-center items-center bg-[#404040d3] group-hover:flex group-hover/edit:transition group-hover/edit:duration-300">View
                                details > </a>
                        </div>

                        {{-- fourth column --}}
                        <div class="group bg-white p-4 rounded shadow flex items-center justify-between relative">
                            <div>
                                <h2 class="text-2xl font-bold mb-2">{{ $products->count() }}</h2>
                                <p class="text-gray-600">Makanan Tersedia</p>
                            </div>
                            {{-- Custom SVG Icon --}}
                            <svg width="115px" height="115px" viewBox="0 0 1024 1024" fill="#0006" class="icon"
                                version="1.1" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M521.58 516.763v-472.816c250.725 22.642 450.175 222.092 472.817 472.817h-472.816zM918.229 593.091h-435.436c-21.963 0-39.769-17.805-39.769-39.769 0 0 0 0 0 0v-435.463c-222.914 20.121-397.682 207.273-397.682 435.436 0 241.605 195.898 437.452 437.451 437.451 228.163 0 415.339-174.715 435.436-397.657z">
                                    </path>
                                </g>
                            </svg>
                            <a href="{{ route('detail.product') }}"
                                class="hidden absolute w-full font-bold text-white h-full left-0 justify-center items-center bg-[#404040d3] group-hover:flex group-hover/edit:transition group-hover/edit:duration-300">View
                                details > </a>
                        </div>
                    </div>
                </div>


            </div>
        </body>

        </html>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p>Data Pesanan</p>
            <div class="flex justify-between">
                <!-- Search input -->
                <form action="{{ route('laporan') }}" method="GET">
                    <label for="date">Filter by Date:</label>
                    <input type="date" id="date" name="date" class="rounded-md"
                        value="{{ request('date') }}">
                    <button type="submit" class="bg-blue-700 text-white p-2 px-3 rounded-md">Filter</button>
                </form>
                <input type="text" id="searchInput"
                    class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 "
                    placeholder="Search...">
            </div>
            <div class="w-full flex flex-col">
                <div class="w-full">
                    @foreach ($pemesanan as $item)
                        <div class="w-full bg-gray-100 my-3 rounded-lg p-16 flex flex-col">
                            <span>No. {{ $i++ }}</span>
                            <div class="h-[2px] bg-black w-full my-3"></div>
                            <div class="flex justify-between">
                                <span>Tanggal : </span>
                                <span>{{ $item->created_at }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Nomor Meja : </span>
                                <span>{{ $item->meja_id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Status Pemesanan : </span>
                                <span>{{ $item->status_pemesanan }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Status Pembayaran: </span>
                                <span>{{ $item->status_pembayaran }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Total Pembayaran : </span>
                                <span>
                                    @php
                                        $harTot = 0;
                                        for ($a = 0; $a < count($item['Detail']); $a++) {
                                            $harTot = $harTot + (int) $item['Detail'][$a]['Cart']['Foods']['price'] * (int) $item['Detail'][$a]['Cart']['quantity'];
                                        }
                                    @endphp
                                    {{ number_format($harTot, 2, ',', '.') }}
                                </span>
                            </div>
                            <div class="h-[1px] bg-gray-400 w-full my-3"></div>
                            <span class="text-xl font-semibold">Pesanan : </span>
                            <div class="h-[2px] bg-black w-full my-3"></div>
                            @foreach ($item['Detail'] as $el)
                                <div class="flex justify-between">
                                    <span>Food Name : </span>
                                    <span>{{ $el->cart->foods->name }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span>Quantity : </span>
                                    <span>{{ $el->cart->quantity }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Harga Produk : </span>
                                    <span>{{ number_format((int) $el->cart->foods->price, 2, ',', '.') }}</span>
                                </div>
                                <div class="h-[1px] bg-gray-400 w-full my-3"></div>
                            @endforeach
                        </div>
                    @endforeach
                    <!-- Pagination links -->
                    {{ $pemesanan->links() }}
                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>

<script>
    // Function to filter Pesanan items based on search query
    function filterPesananItems(query) {
        const pesananItems = document.querySelectorAll('.w-full.bg-gray-100');
        pesananItems.forEach(item => {
            // Get the text content of relevant elements within the pesanan item
            const textContent = item.textContent.toLowerCase();
            // Show or hide the pesanan item based on whether the query matches any part of its text content
            if (textContent.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Event listener for the search input
    document.getElementById('searchInput').addEventListener('input', function(event) {
        const query = event.target.value.trim().toLowerCase();
        filterPesananItems(query);
    });
</script>
