<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Wijzig Leveranciergegevens</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($opgeslagen)
                    <p class="rounded-md bg-green-100 p-4 text-green-800" role="status">De wijzigingen zijn doorgevoerd</p>
                @else
                    <p class="rounded-md bg-red-100 p-4 text-red-800" role="alert">Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.</p>
                @endif
                <a class="mt-4 inline-block underline text-indigo-600" href="{{ $detailUrl }}">Terug naar Leverancier Details</a>
            </div>
        </div>
    </div>

    <script>
        window.setTimeout(() => window.location.replace({{ Illuminate\Support\Js::from($detailUrl) }}), 3000);
    </script>
</x-app-layout>
