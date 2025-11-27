<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('todo') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                
                <div class="md:flex md:items-center mb-6">
                     <div class="md:w-1/3">
                        <x-label for="nimi" value="{{ __('Nimi') }}" />
                    </div>
                        <div class="md:w-1/3">
                            {{ $todo->nimi }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
