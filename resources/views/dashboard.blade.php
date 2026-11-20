<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    <p class="mt-2">Ingelogd als <strong>{{ auth()->user()->name }}</strong> met rol <strong>{{ auth()->user()->role }}</strong>.</p>

                    @if (auth()->user()->hasRole('admin'))
                        <p class="mt-4"><a class="underline text-indigo-600" href="{{ route('admin.dashboard') }}">Ga naar admin-pagina</a></p>
                    @elseif (auth()->user()->hasRole('manager'))
                        <p class="mt-4"><a class="underline text-indigo-600" href="{{ route('manager.dashboard') }}">Jamin Manager</a></p>
                    @elseif (auth()->user()->hasRole('klant'))
                        <p class="mt-4"><a class="underline text-indigo-600" href="{{ route('klant.dashboard') }}">Ga naar klant-pagina</a></p>
                    @elseif (auth()->user()->hasRole('magazijn_medewerker'))
                        <p class="mt-4"><a class="underline text-indigo-600" href="{{ route('magazijn.overzicht') }}">Ga naar overzicht magazijn</a></p>
                        <p class="mt-4"><a class="underline text-indigo-600" href="{{ route('magazijn.leveranciers.overzicht') }}">Overzicht leveranciers</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
