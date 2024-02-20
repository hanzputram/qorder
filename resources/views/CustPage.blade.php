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
                            
                        </li>
                        <li>
                            <input id="searchInput" type="text" placeholder="Search..."
                                class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </li>
                        {{-- notif --}}
                        <li class="my-1 relative">
                            <a href="{{ '/cart/' . $mejaId }}" class="hover:text-indigo-700 relative">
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
    <div class=" px-6 pt-6 pb-3">
        <p class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">Kamu Berada Di Meja : <span
                class="">{{ $mejaId }}</span></p>
        <p class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Makanan yang anda pesan akan
            otomatis datang ke meja anda</p>
    </div>
    {{-- Card --}}
    <div class="grid grid-cols-4 sm:grid-cols-8 md:grid-cols-12 border-t-[1.5px] border-[#c6c6c6]">
        @foreach ($foods as $food)
            @if ($food->stock > 0)
                <div
                    class="col-span-2 md:col-span-3 sm:max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 m-5">
                    <a href="{{ '/detail/qorder/' . $mejaId . '/' . $food->id }}">
                        <img class="p-8 rounded-lg" src="{{ asset($food->picture) }}" alt="product image" />
                    </a>
                    <div class="px-5 pb-2">
                        <a href="#">
                            <h5
                                class="text-sm sm:text-lg pb-2 font-semibold tracking-tight text-gray-900 dark:text-white">
                                {{ $food->name }}</h5>
                        </a>
                        <h5 class="text-sm sm:text-lg pb-2 font-semibold tracking-tight text-gray-900 dark:text-white">
                            Stock : {{ $food->stock }}</h5>
                        <div class="flex items-center justify-between my-2">
                            <span class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">Rp.
                                {{ number_format($food->price, 2, ',', '.') }}</span>
                            <form action="{{ route('cart.add', $food->id) }}" method="POST">
                                @csrf
                                <input type="hidden" value="{{ $mejaId }}" name="meja_id" />
                                <input type="hidden" value="{{ $food->id }}" name="food_id" />
                                <button type="submit"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-1 sm:py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                    <span class="hidden lg:block">Add
                                        to cart
                                    </span>
                                    <span class="lg:hidden text-white text-lg font-bold">+</span></button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div
                    class="col-span-2 relative md:col-span-3 sm:max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 m-5">
                    <a href="{{ '/detail/qorder/' . $mejaId . '/' . $food->id }}">
                        <img class="p-8 rounded-lg" src="{{ url($food->picture) }}" alt="product image" />
                    </a>
                    <div class="px-5 pb-2">
                        <a href="#">
                            <h5
                                class="text-sm sm:text-lg pb-2 font-semibold tracking-tight text-gray-900 dark:text-white">
                                {{ $food->name }}</h5>
                        </a>
                        <h5 class="text-sm sm:text-lg pb-2 font-semibold tracking-tight text-gray-900 dark:text-white">
                            Stock : {{ $food->stock }}</h5>
                        <div class="flex items-center justify-between my-2">
                            <span class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">Rp.
                                {{ number_format($food->price, 2, ',', '.') }}</span>
                            <form action="{{ route('cart.add', $food->id) }}" method="POST">
                                @csrf
                                <input type="hidden" value="{{ $mejaId }}" name="meja_id" />
                                <input type="hidden" value="{{ $food->id }}" name="food_id" />
                                <button type="submit"
                                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-1 sm:py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                                    disabled>
                                    <span class="hidden lg:block">Add
                                        to cart
                                    </span>
                                    <span class="lg:hidden text-white text-lg font-bold">+</span></button>
                            </form>
                        </div>
                    </div>
                    <div class="w-[100%] h-[100%] rounded-lg absolute top-0 z-10 bg-[#454545aa] ">

                    </div>
                </div>
            @endif
        @endforeach
    </div>
    <script>
        // Function to filter food items based on search query
        function filterFoods(query) {
            const foodCards = document.querySelectorAll('.col-span-2');
            foodCards.forEach(card => {
                const foodName = card.querySelector('h5').textContent.toLowerCase();
                if (foodName.includes(query.toLowerCase())) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Event listener for search input
        document.getElementById('searchInput').addEventListener('input', function(event) {
            const query = event.target.value.trim();
            filterFoods(query);
        });
    </script>
</body>

</html>
