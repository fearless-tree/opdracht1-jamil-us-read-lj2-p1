<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Levering product</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-6 grid grid-cols-2 gap-2">
                    <div class="font-semibold">Product:</div><div>{{ $product->Naam }}</div>
                    <div class="font-semibold">Leverancier:</div><div>{{ $leverancier->Naam }}</div>
                    <div class="font-semibold">Contactpersoon:</div><div>{{ $leverancier->ContactPersoon }}</div>
                    <div class="font-semibold">Mobiel:</div><div>{{ $leverancier->Mobiel }}</div>
                </div>

                @if (session('levering_fout'))
                    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md" role="alert">{{ session('levering_fout') }}</div>
                    <p class="mb-4 text-sm text-gray-500">Je wordt over 4 seconden teruggestuurd naar de geleverde producten.</p>
                    <script>
                        setTimeout(function () {
                            window.location.assign({{ \Illuminate\Support\Js::from(route('magazijn.leveranciers.producten', $leverancier)) }});
                        }, 4000);
                    </script>
                @endif

                <form method="POST" action="{{ route('magazijn.leveranciers.levering.opslaan', [$leverancier, $product]) }}">
                    @csrf
                    <div>
                        <x-input-label for="Aantal" value="Aantal producteenheden" />
                        <x-text-input id="Aantal" name="Aantal" type="number" min="1" max="2147483647" step="1" class="block mt-1 w-full" :value="old('Aantal')" required autofocus />
                        <x-input-error :messages="$errors->get('Aantal')" class="mt-2" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="DatumEerstvolgendeLevering" value="Datum eerstvolgende levering" />
                        <x-text-input id="DatumEerstvolgendeLevering" name="DatumEerstvolgendeLevering" type="date" class="block mt-1 w-full" :value="old('DatumEerstvolgendeLevering')" required />
                        <x-input-error :messages="$errors->get('DatumEerstvolgendeLevering')" class="mt-2" />
                    </div>
                    <div class="mt-6 flex items-center gap-4">
                        <x-primary-button>Sla op</x-primary-button>
                        <a class="underline text-indigo-600" href="{{ route('magazijn.leveranciers.producten', $leverancier) }}">Terug</a>
                        <a class="underline text-indigo-600" href="{{ route('dashboard') }}">Home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
