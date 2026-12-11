<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th scope="col" class="py-2 pr-4">Naam Product</th>
                                <th scope="col" class="py-2 pr-4">Naam Allergeen</th>
                                <th scope="col" class="py-2 pr-4">Omschrijving</th>
                                <th scope="col" class="py-2 pr-4">Aantal Aanwezig</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producten as $product)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2 pr-4">{{ $product->ProductNaam }}</td>
                                    <td class="py-2 pr-4">{{ $product->AllergeenNaam }}</td>
                                    <td class="py-2 pr-4">{{ $product->Omschrijving }}</td>
                                    <td class="py-2 pr-4">{{ $product->AantalAanwezig }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-2">Er zijn geen producten met allergenen gevonden.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6 flex flex-col gap-4">
                    <a class="self-end underline text-indigo-600" href="{{ route('manager.dashboard') }}">Home</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
