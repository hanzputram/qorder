<x-app-layout>
    <header>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    </header>
    <x-slot name="header">

        <div class="flex justify-between            ">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Your Roles, ') }} {{ Auth::user()->roles }}
            </h2>
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="inline-flex items-center px-3 py-2 ">
                        <div>Pesanan Masuk
                            {{-- @if ($PesananTerimaCount->count() > 0)
                                <span
                                    class="bg-red-500 rounded-full w-6 h-6 text-white text-xs flex items-center justify-center absolute top-0 right-0 transform translate-x-4 -translate-y-1/2">{{ $PesananTerimaCount->count() }}</span>
                            @endif --}}
                        </div>

                        <div class="ml-1">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01a-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('pnow')" class="pb-3">
                        {{ __('Pesanan Sekarang') }}
                        {{-- @if ($PesananTerimaCount->count() > 0)
                            <span
                                class="bg-red-500 rounded-full w-6 h-6 text-white text-xs flex items-center justify-center absolute top-0 right-0 transform translate-x-4 -translate-y-1/2">{{ $PesananTerimaCount->count() }}</span>
                        @endif --}}
                    </x-dropdown-link>

                    <x-dropdown-link :href="route('p.batal')" class="border-none">
                        {{ __('Pesanan Batal') }}
                    </x-dropdown-link>
                </x-slot>
            </x-dropdown>
        </div>
    </x-slot>
    @php
        $i = 1;
    @endphp
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <p>Data Pesanan</p>
            <div class=dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="w-full flex flex-col">
                    <div class="w-full">
                        @foreach ($pemesanan as $item)
                            <div class="w-full bg-gray-100 my-3 rounded-lg p-16 flex flex-col">
                                <span>No. {{ $i++ }}</span>
                                <div class="h-[2px] bg-black w-full my-3"></div>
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
                                    <span>Catatan : </span>
                                    <span>{{ $item->catatan }}</span>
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
                                @if ($item->status_pemesanan != 'selesai' && $item->status_pemesanan != 'riwayat' && $item->status_pemesanan != 'batal' && (auth()->user()->roles == 'Kasir' || auth()->user()->roles == 'Superior'))
                                    <div class="flex justify-between">
                                        <a href="{{ route('set.batal', ['id' => $item->id]) }}">
                                            <button
                                                class="px-4 py-2 bg-blue-700 font-semibold text-white rounded-md">Batal</button>
                                        </a>
                                        <a href="{{ route('set.terima', ['id' => $item->id]) }}">
                                            <button
                                                class="px-4 py-2 bg-blue-700 font-semibold text-white rounded-md">Terima</button>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
