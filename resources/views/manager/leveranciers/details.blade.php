<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Leverancier Details</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <tbody>
                        @foreach ($velden as $veld => $label)
                            <tr class="border-b border-gray-200">
                                <th scope="row" class="w-1/2 py-3 pr-4">{{ $label }}</th>
                                <td class="py-3 break-words">{{ $gegevens->$veld ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                    <a class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700"
                       href="{{ route('manager.leveranciers.edit', ['leverancier' => $gegevens->Id, 'page' => $pagina]) }}">Wijzig</a>
                    <div class="flex gap-4">
                        <a class="underline text-indigo-600" href="{{ route('manager.leveranciers.index', ['page' => $pagina]) }}">Terug</a>
                        <a class="underline text-indigo-600" href="{{ route('manager.dashboard') }}">Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
