<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Your Roles, ') }} {{ Auth::user()->roles }}
        </h2>
    </x-slot>
    @php
        $i = 1;
    @endphp
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p>Data Pesanan</p>
            <div class="flex justify-between">
                <!-- Search input -->
                <form action="{{ route('laporan') }}" method="GET">
                    <label for="date">Filter by Date:</label>
                    <input type="date" id="date" name="date" class="rounded-md" value="{{ request('date') }}">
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
                                    <span>Total Pemabayaran : </span>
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
                                {{-- <div class="h-[2px] bg-black w-full my-3"></div> --}}
                                @if ($item->status_pemesanan != 'expired' && $item->status_pemesanan != 'riwayat')
                                    <div class="flex justify-end">
                                        <a href="{{ route('set.pesanan', ['id' => $item->id]) }}">
                                            <button
                                                class="px-4 py-2 bg-blue-700 font-semibold text-white rounded-md">Selesai</button>
                                        </a>
                                    </div>
                                @endif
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
