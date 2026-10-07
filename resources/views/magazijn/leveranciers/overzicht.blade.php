<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Overzicht leveranciers</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th class="py-2 pr-4">Naam</th>
                                <th class="py-2 pr-4">Contactpersoon</th>
                                <th class="py-2 pr-4">Leveranciernummer</th>
                                <th class="py-2 pr-4">Mobiel</th>
                                <th class="py-2 pr-4">Aantal verschillende producten</th>
                                <th class="py-2 text-center">Toon producten</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leveranciers as $leverancier)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2 pr-4">{{ $leverancier->Naam }}</td>
                                    <td class="py-2 pr-4">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="py-2 pr-4">{{ $leverancier->LeverancierNummer }}</td>
                                    <td class="py-2 pr-4">{{ $leverancier->Mobiel }}</td>
                                    <td class="py-2 pr-4">{{ $leverancier->AantalProducten }}</td>
                                    <td class="py-2 text-center">
                                        {{ $leverancier->AantalProducten }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-2">Er zijn geen leveranciers geregistreerd.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="mt-6"><a class="underline text-indigo-600" href="{{ route('dashboard') }}">Home</a></p>
            </div>
        </div>
    </div>
</x-app-layout>
