<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jamin Manager</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex flex-col items-start gap-2">
                <a class="underline text-indigo-600" href="{{ route('manager.leveranciers.index') }}">Wijzigen Leveranciers</a>
                <a class="underline text-indigo-600" href="{{ route('manager.allergenen.index') }}">Overzicht Allergenen</a>
            </div>
        </div>
    </div>
</x-app-layout>
