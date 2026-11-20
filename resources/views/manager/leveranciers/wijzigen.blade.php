<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Wijzig Leveranciergegevens</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form class="bg-white shadow-sm sm:rounded-lg p-6"
                  method="POST" action="{{ route('manager.leveranciers.update', ['leverancier' => $gegevens->Id, 'page' => $pagina]) }}">
                @csrf
                @method('PATCH')

                <div class="grid gap-4">
                    @foreach ($velden as $veld => $label)
                        <div class="grid gap-1 sm:grid-cols-2 sm:items-start sm:gap-4">
                            <x-input-label :for="$veld" :value="$label" class="sm:pt-2" />
                            <div>
                                <x-text-input :id="$veld" :name="$veld" :type="$veld === 'Mobiel' ? 'tel' : 'text'"
                                              :value="old($veld, $gegevens->$veld)" class="block w-full" required />
                                <x-input-error :messages="$errors->get($veld)" class="mt-1" />
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                    <x-primary-button>Sla op</x-primary-button>
                    <div class="flex gap-4">
                        <a class="underline text-indigo-600"
                           href="{{ route('manager.leveranciers.show', ['leverancier' => $gegevens->Id, 'page' => $pagina]) }}">Terug</a>
                        <a class="underline text-indigo-600" href="{{ route('manager.dashboard') }}">Home</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
