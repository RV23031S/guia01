<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    //  LISTAR (index)
    public function index()
    {
        return response()->json(Autor::all(), 200);
    }

    //  GUARDAR (store)
    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:255']);
        $autor = Autor::create($request->all());
        return response()->json($autor, 201);
    }

    //  VER UNO (show)
    public function show($id)
    {
        $autor = Autor::find($id);
        if (!$autor) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json($autor, 200);
    }

    //  ACTUALIZAR (update)
    public function update(Request $request, $id)
    {
        $autor = Autor::find($id);
        if (!$autor) return response()->json(['message' => 'No encontrado'], 404);
        
        $request->validate(['nombre' => 'required|string|max:255']);
        $autor->update($request->all());
        return response()->json($autor, 200);
    }

    // ELIMINAR (destroy)
    public function destroy($id)
    {
        $autor = Autor::find($id);
        if (!$autor) return response()->json(['message' => 'No encontrado'], 404);
        
        $autor->delete();
        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}