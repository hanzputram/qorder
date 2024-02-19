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
                    <ul class="w-[100%] flex relative justify-end space-x-10 font-semibold text-lg my-auto">
                        <li>

                            <input id="searchInput" type="text" placeholder="Search..."
                                class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </li>
                        <li class="my-1 relative">
                            <!-- Add red circle notification badge with count inside it -->
                            <a href="{{ '/cart/' . $mejaId }}" class="hover:text-indigo-700 relative">
                                Cart @if ($cartItemCount > 0)
                                    <span
                                        class="bg-red-500 rounded-full w-6 h-6 text-white text-xs flex items-center justify-center absolute top-0 right-0 transform translate-x-4 -translate-y-1/2">{{ $cartItemCount }}</span>
                             d   @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
    </nav>

    <!-- Header -->
    <header class="container p-5 mt-10">
        <!-- Detail -->
        <div class="w-full rounded-lg bg-gray-100 flex flex-col">
            <div class="flex flex-col md:flex-row sm:flex:none">
                <img class="w-full md:w-1/3 p-8" src="{{ url($food->picture) }}" alt="product image" />
                <div class="p-8">
                    <h5 class="my-2 text-3xl font-bold">{{ $food->name }}</h5>
                    <p class="font-bold">Deskripsi :</p>
                    <h5 class="font-bold w-[50%] break-words">{{ $food->deskripsi }}</h5>
                    <h5 class="my-4 font-bold mt-7">Stock : {{ $food->stock }}</h5>
                    <p class="font-bold mt-7">Price :</p>
                    <h5 class="font-bold">Rp {{ number_format($food->price, 2, ',', '.') }}</h5>
                </div>
            </div>
            <div class="w-full flex justify-between p-8 align-bottom">
                <a href="{{ '/qorder/' . $mejaId }}" class="font-bold h-[49px] bg-red-700 p-3 rounded-md text-white">
                    <p>
                        Back To Menu
                    </p>
                </a>
                <form action="{{ route('cart.add', $food->id) }}" method="POST">
                    @csrf
                    <input type="hidden" value="{{ $mejaId }}" name="meja_id" />
                    <input type="hidden" value="{{ $food->id }}" name="food_id" />
                    <button type="submit" class="font-bold bg-blue-700 p-3 rounded-md text-white">Add to Cart</button>
                </form>
            </div>
        </div>
    </header>

</body>

</html>
