<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Overzicht leveranciers</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] table-fixed text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-300">
                                <th scope="col" class="py-2 pr-4">Naam</th>
                                <th scope="col" class="py-2 pr-4">Contactpersoon</th>
                                <th scope="col" class="py-2 pr-4">Leveranciernummer</th>
                                <th scope="col" class="py-2 pr-4">Mobiel</th>
                                <th scope="col" class="py-2 text-center">Leverancier Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leveranciers as $leverancier)
                                <tr class="border-b border-gray-200">
                                    <td class="py-2 pr-4 break-words">{{ $leverancier->Naam }}</td>
                                    <td class="py-2 pr-4 break-words">{{ $leverancier->ContactPersoon }}</td>
                                    <td class="py-2 pr-4 break-words">{{ $leverancier->LeverancierNummer }}</td>
                                    <td class="py-2 pr-4">{{ $leverancier->Mobiel }}</td>
                                    <td class="py-2 text-center">
                                        <a class="inline-flex p-2 text-indigo-600 rounded-md focus:ring-2 focus:ring-indigo-500"
                                           href="{{ route('manager.leveranciers.show', ['leverancier' => $leverancier->Id, 'page' => $leveranciers->currentPage()]) }}"
                                           aria-label="Details van {{ $leverancier->Naam }}">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16 4 4 4M4 20l4.5-1 12-12a2.8 2.8 0 0 0-4-4l-12 12L4 20Z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-2">Er zijn geen leveranciers geregistreerd.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-6 flex flex-col gap-4">
                    {{ $leveranciers->links() }}
                    <a class="self-end underline text-indigo-600" href="{{ route('manager.dashboard') }}">Home</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
