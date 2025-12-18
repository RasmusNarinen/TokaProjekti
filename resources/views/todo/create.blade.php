<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('todo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <form class="form bg-white p-6 border-1" action="{{route('todo.store')}}" method="post" >
                    @csrf
                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="nimi" value="{{ __('Nimi') }}" />
                        </div>
                        <div class="md:w-1/3">
                            <x-input id="nimi" class="block mt-1 w-full" type="text" name="nimi" value="" required autofocus />
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="desc" value="{{ __('Tehtävän kuvaus') }}" />
                        </div>
                        <div class="md:w-1/3">
                            <livewire:character-counter />
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="status" value="{{ __('status') }}" />
                        </div>
                        <div class="md:w-1/3">
                            <x-select id="status" class="block mt-1 w-full" name="status" value="" required autofocus>
                                <option value="idea">Idea</option>
                                <option value="toteutetaan">Toteutetaan</option>
                                <option value="aloitettu">Aloitettu</option>
                                <option value="tehty50">Tehty 50%</option>
                                <option value="tehty70">tehty 70%</option>
                                <option value="valmis">Valmis</option>
                                <option value="hylataan">Hylätään ehdotus</option>
                                <option value="seuraava">Tehdään seuraavaan versioon</option>
                            </x-select>
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="date" value="{{ __('Määräpäivä') }}" />
                        </div>
                        <div class="md:w-1/3">
                            <input id="date" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="date" name="date" value="" required autofocus />
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="urgency" value="{{ __('Kiireellisyys') }}" />
                        </div>
                        <div class="md:w-1/3">
                            <x-select id="urgency" class="block mt-1 w-full" type="text" name="urgency" value="" required autofocus>
                                <option value="noRush">Ei kiirettä</option>
                                <option value="now">Heti</option>
                                <option value="yesterday">Eilen</option>
                            </x-select>
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w1/3">

                        </div>
                        <div class="md:w-1/3">
                            <button type="submit" class="bg-transparent hover:bg-indigo-400 text-indigo-500 font-semibold hover:text-white py-2 px-4 border border-indigo-400 hover:border-transparent rounded">Lisää uusi todo</button>
                            <button type="button" onclick="history.back()" class="bg-transparent hover:bg-indigo-400 text-indigo-500 font-semibold hover:text-white py-2 px-4 border border-indigo-400 hover:border-transparent rounded"> Peruuta </button>
                        </div>
                    </div>
                
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
