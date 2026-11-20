<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Geleverde producten</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md" role="status">{{ session('status') }}</div>
            @endif
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-6 grid grid-cols-2 gap-2 max-w-md">
                    <div class="font-semibold">Naam leverancier:</div><div>{{ $leverancier->Naam }}</div>
                    <div class="font-semibold">Contactpersoon:</div><div>{{ $leverancier->ContactPersoon }}</div>
                    <div class="font-semibold">Leveranciernummer:</div><div>{{ $leverancier->LeverancierNummer }}</div>
                    <div class="font-semibold">Mobiel:</div><div>{{ $leverancier->Mobiel }}</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th class="py-2 pr-4">Naam product</th>
                                <th class="py-2 pr-4">Aantal in magazijn</th>
                                <th class="py-2 pr-4">Verpakkingseenheid</th>
                                <th class="py-2 pr-4">Laatste levering</th>
                                <th class="py-2 text-center">Nieuwe levering</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producten as $product)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2 pr-4">{{ $product->Naam }}</td>
                                    <td class="py-2 pr-4">{{ $product->AantalAanwezig ?? 0 }}</td>
                                    <td class="py-2 pr-4">{{ $product->VerpakkingsEenheidinKilogram ?? '-' }} kg</td>
                                    <td class="py-2 pr-4">{{ \Illuminate\Support\Carbon::parse($product->LaatsteLevering)->format('d-m-Y') }}</td>
                                    <td class="py-2 text-center">
                                        <a class="text-blue-600 font-bold text-xl" href="{{ route('magazijn.leveranciers.levering', [$leverancier, $product->Id]) }}" aria-label="Nieuwe levering van {{ $product->Naam }}">+</a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="border-b border-gray-200">
                                    <td colspan="5" class="py-2 pr-4 text-red-600" role="status">Dit bedrijf heeft tot nu toe geen producten geleverd aan Jamin</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $producten->links() }}</div>
                @if ($producten->total() === 0)
                    <p class="mt-2 text-sm text-gray-500">Je wordt over 3 seconden teruggestuurd naar het leveranciersoverzicht.</p>
                    <script>
                        setTimeout(function () {
                            window.location.assign({{ \Illuminate\Support\Js::from(route('magazijn.leveranciers.overzicht')) }});
                        }, 3000);
                    </script>
                @endif
                <div class="mt-6 flex gap-4">
                    <a class="underline text-indigo-600" href="{{ route('magazijn.leveranciers.overzicht') }}">Terug</a>
                    <a class="underline text-indigo-600" href="{{ route('dashboard') }}">Home</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
