<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('todo') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <div class="md:flex md:items-center mb-6">
                    <div class="md:w-1/3">
                        <x-label for="nimi" value="{{ __('Nimi') }}" />
                    </div>
                        <div class="md:w-1/3">
                            {{ $todo->nimi }}
                        </div>
                </div>

                <div class="md:flex md:items-center mb-6">
                    <div class="md:w-1/3">
                        <x-label for="nimi" value="{{ __('Tehtävän kuvaus') }}" />
                    </div>
                        <div class="md:w-1/3">
                            {{ $todo->desc }}
                        </div>
                </div>
                

                <button type="button" onclick="history.back()" class="bg-transparent hover:bg-indigo-400 text-indigo-500 font-semibold hover:text-white py-2 px-4 border border-indigo-400 hover:border-transparent rounded"> Takaisin </button>


            </div>
        </div>
    </div>
</x-app-layout>
