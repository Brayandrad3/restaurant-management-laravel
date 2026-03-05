<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categorias.create');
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
            'tipo_comida' => 'required|string|max:255',
            'codigo' => 'required|numeric|unique:categorias,codigo',
            'estado' => 'required|string|max:255'
        ]);

        Categoria::create($request->all());

        return redirect('/categorias')->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categorias)
    {
        return view('categorias.show', compact('categorias'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categorias)
    {
        return view('categorias.edit', compact('categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categorias)
    {
        //Validacion de campos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'tipo_comida' => 'required|string|max:255',
            'codigo' => 'required|numeric|unique:categorias,codigo,'.$categorias->id,
            'estado' => 'required|string|max:255'
        ]);

        $categorias->update($request->all());

        return redirect('/categorias')->with('success', 'Categoría actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categorias)
    {
        $categorias->delete();
        return redirect('/categorias')->with('success', 'Categoría eliminada exitosamente.');
    }
}
