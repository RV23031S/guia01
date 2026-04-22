<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestamo; // Asegúrate de que el modelo sea singular
use Illuminate\Support\Facades\Auth;
use App\Models\Libro;
use App\Models\User;

class PrestamoController extends Controller
{
    public function index()
    {
        // Cargamos el usuario y los libros para que el JSON sea completo
        return response()->json(Prestamo::with(['usuario', 'libros'])->get(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha_prestamo' => 'required|date',
            'fecha_devolucion' => 'required|date|after:fecha_prestamo',
            'libros' => 'required|array', // Array de IDs de libros
            'libros.*' => 'exists:libros,id'
        ]);

        //  Creamos el préstamo ligado al usuario autenticado
        $prestamo = Prestamo::create([
            'id_usuario' => Auth::id(), // Toma el ID del token de Bruno
            'fecha_prestamo' => $request->fecha_prestamo,
            'fecha_devolucion' => $request->fecha_devolucion,
        ]);

        // Guardamos en la tabla detalle_prestamos (Relación muchos a muchos)
        $prestamo->libros()->attach($request->libros);

        return response()->json($prestamo->load(['usuario', 'libros']), 201);
    }

    public function show(string $id)
    {
        $prestamo = Prestamo::with(['usuario', 'libros'])->find($id);
        if (!$prestamo) return response()->json(['message' => 'No encontrado'], 404);
        return response()->json($prestamo, 200);
    }

    public function update(Request $request, string $id)
    {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['message' => 'No encontrado'], 404);

        $request->validate([
            'fecha_devolucion' => 'date|after:fecha_prestamo',
            'libros' => 'array'
        ]);

        $prestamo->update($request->only(['fecha_devolucion']));

        if ($request->has('libros')) {
            $prestamo->libros()->sync($request->libros);
        }

        return response()->json($prestamo->load(['usuario', 'libros']), 200);
    }

    public function destroy(string $id)
    {
        $prestamo = Prestamo::find($id);
        if (!$prestamo) return response()->json(['message' => 'No encontrado'], 404);
        
        $prestamo->delete(); // Gracias al cascade en la migración, se borra el detalle también
        return response()->json(['message' => 'Préstamo eliminado'], 200);
    }
}