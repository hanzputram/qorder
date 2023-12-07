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
                            <a href="#" class="hover:text-indigo-700">Food</a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-indigo-700">Drink</a>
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
            <a href="qorder"> <i class='bx bx-left-arrow-alt text-3xl'></i></a>
        </div>
    </header>
    <div class="bg-white shadow-sm mx-0 my-10 lg:mx-10 p-7 lg:rounded-lg">
        @foreach ($cart as $item)
            <div class="w-full border-b-2 grid grid-cols-3 items-center align-middle mx- h-[100px]">
                <div class="cols-span-1 font-medium">
                    {{ $item['name'] }}
                </div>
                <div class="cols-span-1 font-medium">
                    <form action="{{ route('cart.update', ['foodId' => $item['id']]) }}" method="POST"
                        style="display:inline;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="action" value="increase">
                        <button type="submit" class="font-bold text-xl mx-3">+</button>
                    </form>
                    {{ $item['stock'] }}
                    <form action="{{ route('cart.update', ['foodId' => $item['id']]) }}" method="POST"
                        style="display:inline;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="action" value="decrease">
                        <button type="submit" class="font-extrabold text-xl mx-3">-</button>
                    </form>
                </div>
                <div class="col-span-1 font-medium">
                    Rp. {{ number_format($item['price'], 2, ',', '.') }}
                </div>
                <div class="col-span-1 ml-[270%] mt-[-27%]">
                    <form action="{{ route('cart.remove') }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="foodId" value="{{ $item['id'] }}">
                        <button type="submit"><i class='bx bx-trash hover:text-red-500 duration-[0.3s]'></i></button>
                    </form>
                </div>
            </div>
        @endforeach
        <div>
            <a href="/qorder">Back To Menu</a>
            <strong>Total Price : Rp. {{ number_format($totalPrice, 2, ',', '.') }}</strong>
        </div>
</body>

</html>
