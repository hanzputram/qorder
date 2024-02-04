<x-app-layout>
    <x-slot name="header">
        <div class="flex">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Create Meja') }}
            </h2>
        </div>
    </x-slot>
    <form method="post" action="/mejaCreate">
        @csrf
        <div class="flex flex-col bg-white shadow-sm mx-0 my-10 lg:mx-10 p-7 lg:rounded-lg">
            <label class="mx-4" for="nomor_meja">Meja :</label>
            <input class="rounded-md mb-2 mx-4 border-[#0000005c]"
                value="{{ count($meja) > 0 ? $meja[0]->nomor_meja + 1 : 1 }}" id="nomor_meja" type="number"
                name="nomor_meja" required>

            <strong class="mx-4 mb-3">Jumlah Meja : {{ count($meja) }}</strong>

            <button class="p-2 w-64 mx-4 bg-blue-500 rounded-md text-white hover:bg-blue-800 transition-[0.5s]"
                type="submit">Create Meja</button>
        </div>
    </form>
</x-app-layout>
