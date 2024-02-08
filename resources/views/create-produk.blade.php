<x-app-layout>
    <x-slot name="header">
        <div class="flex">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Create Product') }}
            </h2>
        </div>
    </x-slot>
    <form method="post" action="/products/store" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-col bg-white shadow-sm mx-0 my-10 lg:mx-10 p-7 lg:rounded-lg">
            <label class="mx-4" for="name">Name:</label>
            <input class="rounded-md mb-4 mx-4 border-[#0000005c]" id="name" type="text" name="name"
                autocomplete="off" required>

            <label class="mx-4" for="name">Deskripsi:</label>
            <input class="rounded-md mb-4 mx-4 border-[#0000005c]" id="deskripsi" type="text" name="deskripsi"
                autocomplete="off" required>

            <label class="mx-4" for="picture">Picture:</label>
            <input
                class="mb-4 mx-4 file:p-2 file:border-none file:rounded-md  file:bg-blue-500 file:text-white file:cursor-pointer hover:file:bg-blue-800 file:transition-[0.5s]"
                type="file" name="picture" id="picture" required>

            <input type="hidden" name="stock" value="1">

            <label class="mx-4" for="price">Price:</label>
            <input class="rounded-md mb-4 mx-4 border-[#0000005c]" id="price" type="number" name="price"
                step="1000" min="1000" autocomplete="off" required>

            <button class="p-2 w-64 mx-4 bg-blue-500 rounded-md text-white hover:bg-blue-800 transition-[0.5s]"
                type="submit">Add Product</button>
        </div>
    </form>
</x-app-layout>
