<x-app-layout>
    <x-slot name="header">
        <div class="flex h-[30%]">
        </div>
    </x-slot>
    @foreach ($foods as $food)
        <form method="post" action="foods/{{ $food->id }}/addstock" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex flex-col bg-white shadow-sm mx-0 my-10 lg:mx-10 p-7 lg:rounded-lg">
                <label for="name" class="font-bold text-xl">Name</label>
                <input class="rounded-md mb-4 mx-4 border-[#0000005c]" type="text" name="name"
                    value="{{ $food->name }}">

                <label class="mx-4" for="picture">Picture:</label>
                <input
                    class="mb-4 mx-4 file:p-2 file:border-none file:rounded-md  file:bg-blue-500 file:text-white file:cursor-pointer hover:file:bg-blue-800 file:transition-[0.5s]"
                    type="file" name="picture" id="picture">
                <div class="mx-4 mb-10">
                    <p class="text-gray-500 ">
                        Current Picture :
                    </p>
                    <img class="w-[20%]" src="{{ url($food->picture) }}">
                </div>


                <label for="stock" class="mx-4">Deskripsi :</label>
                <textarea name="deskripsi" id="deskripsi" cols="30" rows="5" class="mx-4">{{ $food->deskripsi }}</textarea>

                <label for="stock" class="mx-4">Stock :</label>
                <input class="rounded-md mb-4 mx-4 border-[#0000005c]" type="number" name="stock"
                    value="{{ $food->stock }}" min="1">

                <label for="price" class="mx-4">Harga :</label>
                <input class="rounded-md mb-4 mx-4 border-[#0000005c]" type="number" name="price"
                    value="{{ $food->price }}" min="1000">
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
