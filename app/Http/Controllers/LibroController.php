<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        return response()->json(Libro::with(['categoria', 'autores'])->get(), 200);
    }

    public function store(Request $request)
    {
        // Validamos los campos reales de tu tabla libros
        $request->validate([
            'titulo' => 'required|string|max:255',
            'anio_publicacion' => 'required|integer',
            'id_categoria' => 'required|exists:categorias,id',
            'autores' => 'required|array', // Array de IDs de los autores [1, 2]
        ]);

        // Guardamos el libro
        $libro = Libro::create($request->all());

        // IMPORTANTE: Guardamos la relación con los autores en la tabla intermedia
        $libro->autores()->attach($request->autores);

        return response()->json($libro->load(['categoria', 'autores']), 201);
    }

    public function show(string $id)
    {
        $libro = Libro::with(['categoria', 'autores'])->find($id);
        if (!$libro) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json($libro, 200);
    }

    public function update(Request $request, string $id)
    {
        $libro = Libro::find($id);
        if (!$libro) return response()->json(['message' => 'No encontrado'], 404);
        
        $request->validate([
            'titulo' => 'string|max:255',
            'id_categoria' => 'exists:categorias,id'
        ]);

        $libro->update($request->all());
        
        // Si mandas autores nuevos, los sincronizamos
        if ($request->has('autores')) {
            $libro->autores()->sync($request->autores);
        }

        return response()->json($libro->load(['categoria', 'autores']), 200); 
    }

    public function destroy(string $id)
    {
        $libro = Libro::find($id);
        if (!$libro) return response()->json(['message' => 'No encontrado'], 404);
        
        $libro->delete();
        return response()->json(['message' => 'Libro eliminado correctamente'], 200);
    }
}