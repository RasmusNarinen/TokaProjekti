<?php

namespace App\Http\Controllers;

use App\Models\todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $todo = todo::all();
        return view('todo.index', compact('todo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('todo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nimi' => 'required|string|max:50',
             'desc' => 'nullable|string|max:500',
             'status' => 'required|in:idea,toteutetaan,aloitettu,tehty50,tehty70,valmis,hylky,seuraava',
             'date' => 'required',
            'urgency' => 'required',

        ]);
        todo::create($request->all());
        return redirect()->route('todo.index')->with('success', 'Lisäys onnistui');

    }

    /**
     * Display the specified resource.
     */
    public function show(todo $todo)
    {
        //
        return view('todo.show', compact('todo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(todo $todo)
    {
        //
        return view('todo.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, todo $todo)
    {
        //
        $request -> validate([
            'nimi' => 'required',
        ]);

        $todo->update($request->all());

        return redirect()->route('todo.index')->with('success','Päivitys onnistui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(todo $todo)
    {
        //
        $todo->delete();
        return redirect()->route('todo.index')->with('success', 'Poisto onnistui');
    }
}
