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

                <form method="GET" action="{{ route('manager.allergenen.index') }}" class="mb-6 flex flex-wrap items-center gap-4">
                    <label for="allergeen" class="font-medium">Allergeen:</label>
                    <select id="allergeen" name="allergeen" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Alle allergenen</option>
                        @foreach ($allergenen as $allergeen)
                            <option value="{{ $allergeen->Id }}" @selected($gekozenAllergeen === (int) $allergeen->Id)>{{ $allergeen->Naam }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Maak selectie</button>
                </form>
                <x-input-error :messages="$errors->get('allergeen')" class="-mt-4 mb-6" />

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th scope="col" class="py-2 pr-4">Naam Product</th>
                                <th scope="col" class="py-2 pr-4">Naam Allergeen</th>
                                <th scope="col" class="py-2 pr-4">Omschrijving</th>
                                <th scope="col" class="py-2 pr-4">Aantal Aanwezig</th>
                                <th scope="col" class="py-2 text-center">info</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producten as $product)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2 pr-4">{{ $product->ProductNaam }}</td>
                                    <td class="py-2 pr-4">{{ $product->AllergeenNaam }}</td>
                                    <td class="py-2 pr-4">{{ $product->Omschrijving }}</td>
                                    <td class="py-2 pr-4">{{ $product->AantalAanwezig }}</td>
                                    <td class="py-2 text-center">
                                        <a class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-indigo-600 font-bold text-indigo-600 hover:bg-indigo-50"
                                           href="{{ route('manager.allergenen.leverancier', ['product' => $product->ProductId, 'allergeen' => $gekozenAllergeen, 'page' => $producten->currentPage()]) }}"
                                           aria-label="Leveranciergegevens van {{ $product->ProductNaam }}">?</a>
                                    </td>
                                </tr>
                            @empty
                                @if ($foutmelding === null)
                                    <tr><td colspan="5" class="py-2">Er zijn geen producten met allergenen gevonden.</td></tr>
                                @endif
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6 flex flex-col gap-4">
                    {{ $producten->withQueryString()->links() }}
                    <a class="self-end underline text-indigo-600" href="{{ route('manager.dashboard') }}">Home</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
