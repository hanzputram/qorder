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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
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
                        <li>
                            <a href="/cart" class="text-blue-500 hover:text-indigo-700">Cart</a>
                        </li>
                    </ul>
                </div>
            </div>
    </nav>
    <header class="bg-gray-300 dark:bg-gray-800 shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <a href="{{ '/qorder/' . $mejaId }}"> <i class='bx bx-left-arrow-alt text-3xl'></i></a>
        </div>
    </header>
    <div class="bg-white shadow-sm mx-0 my-10 lg:mx-10 p-7 lg:rounded-lg">

        @foreach ($cartItems as $cartItem)
            @foreach ($cartItem->foods as $food)
                {{-- <p class="p-52">
                    {{ $cartItem }}
                </p> --}}
                <div class="w-full border-b-2 grid grid-cols-3 items-center align-middle mx- h-[100px]">
                    <div class="cols-span-1 font-medium">
                        {{ $food->name ? $food->name : '' }}
                    </div>
                    <div class="cols-span-1 font-medium">
                        {{-- {{$food }} --}}
                        <form
                            action="{{ route('cart.update', ['foodId' => $food['pivot']['food_id'], 'mejaId' => $mejaId]) }}"
                            method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="action" value="increase">
                            <input type="hidden" name="mejaId" value="{{ $mejaId }}">
                            <button type="submit" class="font-bold text-xl mx-3">+</button>
                        </form>
                        {{ $food['pivot']['quantity'] }}
                        <form
                            action="{{ route('cart.update', ['foodId' => $food['pivot']['food_id'], 'mejaId' => $mejaId]) }}"
                            method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="action" value="decrease">
                            <input type="hidden" name="mejaId" value="{{ $mejaId }}">
                            <button type="submit" class="font-extrabold text-xl mx-3">-</button>
                        </form>
                    </div>
                    <div class="col-span-1 font-medium">
                        Rp. {{ number_format($food->price, 2, ',', '.') }}
                    </div>
                    <div class="col-span-1 ml-[270%] mt-[-27%]">
                        <form action="{{ route('cart.remove') }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="foodId" value="{{ $food['pivot']['food_id'] }}">
                            <input type="hidden" name="mejaId" value="{{ $mejaId }}">
                            <button type="submit"><i
                                    class='bx bx-trash hover:text-red-500 duration-[0.3s]'></i></button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endforeach
        <div class="mt-5">
            <strong class=>Total Price : Rp. {{ number_format($totalPrice, 2, ',', '.') }}</strong>
            <button id="checkoutButton">Checkout</button>
            <script>
                // Fungsi utuk menampilkan SweetAlert dengan dua tombol
                function showPaymentOptions() {
                    // Definisikan variabel food di sini atau pastikan sudah didefinisikan sebelumnya
                    var cartItem = getCartData(); // Gantilah ini dengan cara Anda mendapatkan data keranjang

                    Swal.fire({
                        title: 'Pilih metode pembayaran',
                        showCancelButton: true,
                        confirmButtonText: 'Cash',
                        cancelButtonText: 'Online',
                        reverseButtons: true,
                        icon: 'question'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Pilihan Cash
                            handlePayment('cash', cartItem);
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            // Pilihan Online
                            handlePayment('online', cartItem);
                        }
                    });
                }

                // Fungsi untuk menangani pembayaran
                function handlePayment(paymentMethod, cartItem) {
                    // Lakukan sesuatu dengan pilihan pembayaran (misalnya, kirim ke server)

                    // Contoh: Menampilkan SweetAlert tergantung pada metode pembayaran yang dipilih
                    if (paymentMethod === 'cash') {
                        // Kirim data keranjang ke console
                        console.log('Data Keranjang:', JSON.stringify(cartItem));

                        // Tampilkan pesan bahwa pesanan terkirim dan menunggu pembayaran Cash
                        Swal.fire({
                            title: 'Pesanan Terkirim!',
                            text: 'Bayar pesanan anda ketika semua pesanan telah tersaji !',
                            icon: 'success'
                        });
                    } else if (paymentMethod === 'online') {
                        // Lakukan sesuatu untuk pembayaran online jika diperlukan
                        // ...

                        // Tampilkan pesan bahwa pesanan terkirim dan dapat dibayar secara online
                        Swal.fire({
                            title: 'Pesanan Terkirim!',
                            text: 'Pesanan Anda telah terkirim dan dapat Anda bayar secara online.',
                            icon: 'success'
                        });
                    }
                }

                // Event listener untuk tombol Checkout
                document.getElementById('checkoutButton').addEventListener('click', showPaymentOptions);

                // Fungsi placeholder untuk mendapatkan data keranjang (gantilah sesuai kebutuhan)
                function getCartData() {
                    // Gantilah 'url' dengan URL endpoint yang sesuai pada server Anda
                    var url = '/api/cart'; // Misalnya, '/api/cart' adalah URL endpoint API Anda

                    // Melakukan permintaan AJAX untuk mendapatkan data keranjang
                    return $.ajax({
                        url: url,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            console.log('Data keranjang get:', data);

                            // Call postCartData inside the success callback
                            postCartData(data);
                        },
                        error: function(error) {
                            console.error('Gagal mengambil data keranjang:', error);
                        }
                    });
                }

                function postCartData(data) {
                    // Gantilah 'url' dengan URL endpoint yang sesuai pada server Anda
                    var url = '/api/pesan'; // Misalnya, '/api/cart' adalah URL endpoint API Anda

                    // Melakukan permintaan AJAX untuk mendapatkan data keranjang
                    return $.ajax({
                        url: url,
                        type: 'post',
                        dataType: 'json',
                        data: {
                            cartData: data
                        },
                        success: function(data) {
                            // Handle data yang diterima dari server
                            console.log('Data keranjang postttt:', data);
                        },
                        error: function(error) {
                            console.error('Gagal mengambil data keranjang:', error);
                        }
                    });
                }

                getCartData().catch(function(error) {
                    console.error(error);
                });
            </script>
        </div>
</body>

</html>
