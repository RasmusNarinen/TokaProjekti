<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('todo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <h2 class="shadow-md text-center">Järjestelmässä olevat todo merkinnät</h2>

                <div class="mt-5 ml-14">
                    <a href="{{ route('todo.create') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out shadow-xl"> Uusi todo</a>
                </div>

                <div class="overflow-hidden rounded-lg border-2 border-gray-100 shadow-md mx-10 my-8">
                    <table class="w-full">
                    <thead>
                        <tr class="bg-gray-100 border-b-2 border-indigo-400">

                            <td class="pr-5 pl-5">
                                Toiminnot
                            </td>
                            <td class="pr-5 pl-5">
                                Nimi
                            </td>

                            <td class="pr-5 pl-5">
                                Status
                            </td>
                            
                            <td class="pr-5 pl-5">
                                Määräpäivä
                            </td>
                            
                            <td class="pr-5 pl-5">
                                Kiireellisyys
                            </td>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($todo as $tdo)
                        <tr class="odd:bg-white even:bg-gray-100 border-b border-default">
                            <td scope="row" class="inline-flex m-2">
                                <a href="{{ route ('todo.show', [$tdo->id])}}"><img src="icon/katso.png" class='ml-3' alt="Katso" title="Katso" width='20'></a>
                                <a href="{{ route ('todo.edit', [$tdo->id])}}"><img src="icon/muokkaa.png" class='mx-2' alt="Muokkaa" title="Muokkaa" width='20'></a>
                                
                                <form action="{{ route ('todo.destroy', [$tdo->id])}}" method="post" >
                                    @csrf
                                    @method('DELETE')
                                    <button type='submit' class=''
                                    onclick="return confirm('Haluatko varmasti poistaa?')">
                                        <img src="icon/poista.png" alt="Poista" title="Poista" width='20'>
                                    </button>
                                </form>

                            </td>
                            <td class="pr-5 pl-5">
                                {{ $tdo->nimi }}
                            </td>

                            <td class="pr-5 pl-5">
                                {{ $tdo->status=="idea"?"Idea":"" }}
                                {{ $tdo->status=="toteutetaan"?"Toteutetaan":"" }}
                                {{ $tdo->status=="aloitettu"?"Aloitettu":"" }}
                                {{ $tdo->status=="tehty50"?"Tehty 50%":"" }}
                                {{ $tdo->status=="tehty70"?"Tehty 70%":"" }}
                                {{ $tdo->status=="valmis"?"Valmis":"" }}
                                {{ $tdo->status=="hylataan"?"Hylätään ehdotus":"" }}
                                {{ $tdo->status=="seuraava"?"Tehdään seuraavaan versioon":"" }}
                            </td>
                            
                            <td class="pr-5 pl-5">
                                    {{date('d.m.Y',strtotime ($tdo->date)) }}
                            </td>
                            
                            <td class="pr-5 pl-5">
                                    {{ $tdo->urgency=="noRush"?"Ei kiirettä":"" }}
                                    {{ $tdo->urgency=='yesterday'?"Eilen":"" }}
                                    {{ $tdo->urgency=='now'?"Heti":""}}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                    </table>    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
