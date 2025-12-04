<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('todo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <h2>Järjestelmässä olevat todo merkinnät</h2>
                <a href="{{ route('todo.create') }}" class="bg-red-500 p-2 rounded m-2"> Uusi todo</a>
                
                <table class="bg-gray-200 m-2">
                    <thead>
                        <tr class="border-2 border-red-600">

                            <td>
                                Komennot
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
                        @foreach ($todo as $todo)
                        <tr>
                            <td class="inline-flex m-2">
                                <a href="{{ route ('todo.show', [$todo->id])}}"><img src="icon/katso.jpg" alt="Katso" width='20'></a>
                                <a href="{{ route ('todo.edit', [$todo->id])}}"><img src="icon/muokkaa.png" alt="Muokkaa" width='20'></a>
                                
                                <form action="{{ route ('todo.destroy', [$todo->id])}}" method="post" >
                                    @csrf
                                    @method('DELETE')
                                    <button type='submit' class='btn btn-dnager btn-sm'
                                    onclick="return confirm('Haluatko varmasti poistaa?')">
                                        <img src="icon/poista.jpg" alt="Poista" width='20'>
                                    </button>
                                </form>

                            </td>
                            <td class="pr-5 pl-5">
                                {{ $todo->nimi }}
                            </td>

                            <td class="pr-5 pl-5">
                                    {{ $todo->status }}
                            </td>
                            
                            <td class="pr-5 pl-5">
                                    {{ $todo->date }}
                            </td>
                            
                            <td class="pr-5 pl-5">
                                    {{ $todo->urgency }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>    

            </div>
        </div>
    </div>
</x-app-layout>
