<x-app-layout>
    <x-slot name="header">
        <div class="flex h-[30%]">
            <form action="{{ route('foods.search') }}" method="GET">
                <input type="text" class="rounded-md relative justify-center items-center border-[#00000000]"
                    name="query" placeholder="Search...">
                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-800 duration-[0.3s] p-2 rounded-lg ml-2 text-white">Search</button>
            </form>
        </div>
    </x-slot>
    @foreach ($foods as $food)
        <form method="post" action="foods/{{ $food->id }}/addstock">
            @csrf

            <div class="flex flex-col bg-white shadow-sm mx-0 my-10 lg:mx-10 p-7 lg:rounded-lg">
                <label for="name" class="font-bold text-xl">Name</label>
                <input class="rounded-md mb-4 mx-4 border-[#0000005c]" type="text" name="name"
                    value="{{ $food->name }}">

                <label for="stock" class="mx-4">Deskripsi</label>
                <input class="rounded-md mb-4 mx-4 border-[#0000005c]" type="text" name="deskripsi"
                    value="{{ $food->deskripsi }}">

                <label for="stock" class="mx-4">Stock</label>
                <input class="rounded-md mb-4 mx-4 border-[#0000005c]" type="number" name="stock"
                    value="{{ $food->stock }}" min="1">

                <label for="price" class="mx-4">Harga</label>
                <input class="rounded-md mb-4 mx-4 border-[#0000005c]" type="number" name="price"
                    value="{{ $food->price }}" min="1000" step="1000">
                <div class="flex">
                    <button class="p-2 w-64 mx-4 bg-blue-500 hover:bg-blue-800 rounded-md text-white"
                        type="submit"><span class="hidden lg:block">Update Product</span><span
                            class="lg:hidden text-white">Update</span></button>
        </form>
        <form action="{{ url('/foods', $food->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit"
                class="p-2 w-64 mx-4 bg-red-500 hover:bg-red-800 rounded-md text-white">Delete</button>
        </form>
        </div>
        </div>
    @endforeach
</x-app-layout>
