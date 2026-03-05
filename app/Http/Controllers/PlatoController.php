<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use App\Models\Categoria;
use Illuminate\Http\Request;

class PlatoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $platos = Plato::all();
        $categorias = Categoria::all();
        return view('platos.index', compact('platos', 'categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();
        return view('platos.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validacion de campos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'calorias' => 'required|integer',
            'tiempo_preparacion' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'disponibilidad' => 'required|string|max:255'
        ]);

        Plato::create($request->all());

        return redirect('platos')->with('success', 'Plato creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Plato $plato)
    {
        $categoria = Categoria::all();
        return view('platos.show', compact('plato', 'categoria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plato $plato)
    {
        $categorias = Categoria::all();

        return view('platos.edit', compact('plato', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plato $plato)
    {
        //Validacion de campos
        $request->validate([
        'nombre' => 'required|string|max:255',
        'descripcion' => 'required|string|max:255',
        'precio' => 'required|numeric',
        'calorias' => 'required|integer',
        'tiempo_preparacion' => 'required|integer',
        'categoria_id' => 'required|exists:categorias,id',
        'disponibilidad' => 'required|string|max:255'
    ]);

    $plato->update($request->all());

    return redirect('platos')->with('success', 'Plato actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plato $plato)
    {
        $plato->delete();

        return redirect('platos')->with('success', 'Plato eliminado correctamente');
    }
}
