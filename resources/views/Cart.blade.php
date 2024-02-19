<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text&family=Rubik+Wet+Paint&family=UnifrakturCook:wght@700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite('resources/css/app.css')
    <title>Qorder</title>
    <style>
        .qorder1 {
            font-family: 'Libre Caslon Text', serif;
        }
    </style>
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('VITE_CLIENT_KEY') }}"></script>
</head>

<body class="bg-gray-200">
    <nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 dark:border-gray-800 relative">
        <!-- Primary Navigation Menu -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex w-[100%]">
                    <p class="qorder1 w-[100%] h-[100%] relative left-[-15px] py-2 text-4xl font-light">
                        Qorder
                    </p>
                    <ul class="w-[100%] flex relative justify-end space-x-10 font-semibold text-lg py-4">
                        <li>
                            <a href="#" class="hover:text-indigo-700">Contact</a>
                        </li>
                        <li class="my-1 relative">
                            <!-- Add red circle notification badge with count inside it -->
                            <a href="{{ '/cart/' . $meja_id }}" class="hover:text-indigo-700 relative">
                                Cart
                                {{-- @if ($cartItemCount > 0)
                                <span
                                        class="bg-red-500 rounded-full w-6 h-6 text-white text-xs flex items-center justify-center absolute top-0 right-0 transform translate-x-4 -translate-y-1/2">{{ $cartItemCount }}</span>
                                @endif --}}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
    </nav>
    <header class="bg-gray-300 dark:bg-gray-800 shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <a href="{{ '/qorder/' . $meja_id }}"> <i class='bx bx-left-arrow-alt text-3xl'></i></a>
        </div>
    </header>
    <div class="bg-white shadow-sm mx-0 my-10 lg:mx-10 p-7 lg:rounded-lg">
        @foreach ($carts as $item)
            <div class="w-full border-b-2 grid grid-cols-3 items-center align-middle mx- h-[100px]">

                <div class="flex flex-col">
                    <span>
                        {{ $item->Foods->name ? $item->Foods->name : '' }}
                    </span>
                    <div class="flex">
                        <span class="mr-1">
                            Status :
                        </span>

                        <span>
                            {{ $item->status == 'selesai' ? 'Selesai' : null }}
                            {{ $item->status == 'process' ? 'Process' : null }}
                            {{ $item->status == 'pending' ? 'Pending' : null }}
                            {{ $item->status == 'batal' ? 'Batal' : null }}
                        </span>

                    </div>
                </div>
                @if ($item->status != 'process' && $item->status != 'selesai' && $item->status != 'batal')
                    <div class="cols-span-1 font-medium">
                        <form action="{{ route('cart.update', ['cart_id' => $item->id]) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="action" value="increase">
                            <input type="hidden" name="mejaId" value="{{ $meja_id }}">
                            <button type="submit" class="font-bold text-xl mx-3">+</button>
                        </form>
                        {{ $item['quantity'] }}
                        <form action="{{ route('cart.update', ['cart_id' => $item->id]) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="action" value="decrease">
                            <input type="hidden" name="mejaId" value="{{ $meja_id }}">
                            <button type="submit" class="font-extrabold text-xl mx-3">-</button>
                        </form>
                    </div>
                @endif
                <div class="col-span-1 font-medium">
                    Rp. {{ number_format($item->Foods->price, 2, ',', '.') }}
                </div>
                @if ($item->status != 'process' && $item->status != 'selesai')
                    <div class="col-span-1 ml-[270%] mt-[-27%]">
                        <form action="{{ route('cart.remove', ['cart_id' => $item->id]) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="meja_id" value="{{ $meja_id }}">
                            <button type="submit"><i
                                    class='bx bx-trash hover:text-red-500 duration-[0.3s]'></i></button>
                        </form>
                    </div>
                @endif
                @if ($item->status == 'process')
                    <form action="{{ Route('batals') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" value="{{ $item->id }}" name="pesanan_id">
                        <input type="hidden" name="meja_id" value="{{ $meja_id }}">
                        <button type="submit" class="bg-red-700 px-3 py-2 text-white font-semibold rounded-lg text-sm">
                            Batal
                        </button>
                    </form>
                @endif
            </div>
        @endforeach

        @if (count($carts) != 0)
            @php
                $allProcessed = true;
                foreach ($carts as $cart) {
                    if ($cart->status != 'process' && $cart->status != 'batal') {
                        $allProcessed = false;
                        break;
                    }
                }
            @endphp

            <div class="mt-5 flex justify-between">
                <strong>Total Price: Rp. {{ number_format($total_price, 2, ',', '.') }}</strong>
                <input type="text" name="catatan" autocomplete="off" id="catatan"
                    {{ $allProcessed ? 'disabled' : '' }} placeholder="Catatan">
                @if (!$allProcessed)
                    <button id="checkoutButton"
                        class="bg-blue-700 px-3 py-2 text-white font-semibold rounded-lg text-sm">Checkout</button>
                @endif
            </div>
        @else
            <span>Silakan Pesan Terlebih Dahulu</span>
        @endif


</body>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script type="text/javascript">
    const ButtonCheckOut = document.getElementById('checkoutButton');

    ButtonCheckOut.addEventListener('click', () => {
        // Display a modal for payment selection
        Swal.fire({
            title: "Pilih Pembayaran",
            text: "Pilih Pembayaran Dengan Tepat",
            icon: "warning",
            showCancelButton: true,
            cancelButtonColor: "#1500ff",
            confirmButtonColor: "#00ab14",
            cancelButtonText: "Pembayaran Digital",
            confirmButtonText: "Cash"
        }).then((result) => {
            if (result.isConfirmed) {
                // If Cash payment is selected
                var catatanValue = document.getElementById('catatan').value;
                var cartData = {!! json_encode($carts) !!};
                var meja_id = {{ $meja_id }};
                var url = '/api/pesanan/set';

                // Create a new FormData object
                const formData = new FormData();
                // Append data to FormData object
                formData.append('cart[]', JSON.stringify(cartData));
                formData.append('meja_id', meja_id);
                formData.append('status_pembayaran', 'cash');
                formData.append('catatan', catatanValue); // Append catatan value

                // Make a POST request with axios
                axios.post(url, formData).then(res => {
                    if (res.data.success) {
                        setTimeout(() => {
                            window.location.reload();
                        }, 300);
                    }
                });
            }
            if (result.isDismissed) {
                var url = '/api/pay';
                const formData = new FormData();
                var cartData = {!! json_encode($carts) !!};
                var meja_id = {{ $meja_id }};
                var catatanValue = document.getElementById('catatan').value;

                formData.append('cart[]', JSON.stringify(cartData));
                formData.append('status_pembayaran',
                    'online'); // This should set the status to "online"
                formData.append('meja_id', meja_id);
                formData.append('catatan', catatanValue);

                axios.post(url, formData).then(res => {
                    snap.pay(res.data.token, {
                        onSuccess: function(result) {
                            var url = '/api/pesanan/set';
                            axios.post(url, formData).then(res => {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 300);
                            });
                        },
                    })
                });
            }
        });
    })
</script>

</html>
