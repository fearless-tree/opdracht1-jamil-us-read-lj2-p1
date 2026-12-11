<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($foutmelding)
                    <p class="mb-6 rounded-md bg-red-50 p-4 text-red-700" role="alert">{{ $foutmelding }}</p>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th scope="col" class="py-2 pr-4">Naam Leverancier</th>
                                <th scope="col" class="py-2 pr-4">Contactpersoon</th>
                                <th scope="col" class="py-2 pr-4">Mobiel</th>
                                <th scope="col" class="py-2 pr-4">Stad</th>
                                <th scope="col" class="py-2 pr-4">Straat</th>
                                <th scope="col" class="py-2 pr-4">Huisnummer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($leverancier !== null)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2 pr-4">{{ $leverancier->Naam }}</td>
                                    <td class="py-2 pr-4">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="py-2 pr-4">{{ $leverancier->Mobiel }}</td>
                                    @if ($leverancier->Stad === null)
                                        <td colspan="3" class="py-2 pr-4">Er zijn geen adresgegevens bekend</td>
                                    @else
                                        <td class="py-2 pr-4">{{ $leverancier->Stad }}</td>
                                        <td class="py-2 pr-4">{{ $leverancier->Straat }}</td>
                                        <td class="py-2 pr-4">{{ $leverancier->Huisnummer }}</td>
                                    @endif
                                </tr>
                            @elseif ($foutmelding === null)
                                <tr><td colspan="6" class="py-2">Er is geen leverancier bekend voor dit product.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-6 flex justify-end gap-4">
                    <a class="underline text-indigo-600" href="{{ route('manager.allergenen.index', request()->only(['allergeen', 'page'])) }}">Terug</a>
                    <a class="underline text-indigo-600" href="{{ route('manager.dashboard') }}">Home</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
