<x-app-layout>
    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Your Roles, ') }} {{ Auth::user()->roles }}
        </h2>
    </x-slot>

    <div>
        <form action="qr" method="POST">
            @csrf

            <input type="text">

        </form>
    </div>
</x-app-layout>
